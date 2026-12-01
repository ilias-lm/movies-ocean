"""
database.py — the "Movie database" box: finds the REAL movies.

Every query is parameterised and the AI never writes SQL: it only produces
filters (genre, year, keywords) that are validated before they reach this file.
"""
import difflib
import re
import unicodedata

import pymysql
import pymysql.cursors

import config

COLUMNS = "id, title, description, image, genre, `year`, page"

# Whitelist: the order name comes from our code, never from user text
ORDERS = {
    "title": "title ASC",
    "newest": "`year` DESC, title ASC",
    "oldest": "`year` ASC, title ASC",
    "random": "RAND()",
}


def _connect():
    return pymysql.connect(
        host=config.DB_HOST,
        port=config.DB_PORT,
        user=config.DB_USER,
        password=config.DB_PASSWORD,
        database=config.DB_NAME,
        charset="utf8mb4",
        cursorclass=pymysql.cursors.DictCursor,
        connect_timeout=5,
    )


def _run(sql, params=()):
    conn = _connect()
    try:
        with conn.cursor() as cur:
            cur.execute(sql, params)
            return cur.fetchall()
    finally:
        conn.close()


def _clean(row):
    year = row.get("year")
    return {
        "id": row.get("id"),
        "title": row.get("title") or "",
        "description": row.get("description") or "",
        "image": row.get("image") or "",
        "genre": (row.get("genre") or "").strip().lower(),
        "year": int(year) if year not in (None, "") else None,
        "page": row.get("page") or "",
    }


def _like(text):
    """Escapes % and _ so a keyword can't act as a wildcard."""
    text = str(text).replace("\\", "\\\\").replace("%", "\\%").replace("_", "\\_")
    return "%" + text + "%"


def _norm(text):
    text = unicodedata.normalize("NFKD", str(text).lower())
    text = "".join(c for c in text if not unicodedata.combining(c))
    text = re.sub(r"[^\w\s]|_", " ", text)
    return re.sub(r"\s+", " ", text).strip()


def _where(genres, year_from, year_to, keywords, exclude_id):
    clauses, params = [], []
    if genres:
        clauses.append("LOWER(genre) IN (%s)" % ",".join(["%s"] * len(genres)))
        params += [str(g).lower() for g in genres]
    if year_from is not None:
        clauses.append("`year` >= %s")
        params.append(int(year_from))
    if year_to is not None:
        clauses.append("`year` <= %s")
        params.append(int(year_to))
    if keywords:
        parts = []
        for kw in keywords:
            parts.append("(title LIKE %s OR description LIKE %s)")
            params += [_like(kw), _like(kw)]
        clauses.append("(" + " OR ".join(parts) + ")")
    if exclude_id is not None:
        clauses.append("id <> %s")
        params.append(int(exclude_id))
    return (" WHERE " + " AND ".join(clauses)) if clauses else "", params


# ---------------------------------------------------------------
# Queries used by the chatbot
# ---------------------------------------------------------------
def find_movies(genres=None, year_from=None, year_to=None, keywords=None,
                order="title", limit=20, exclude_id=None):
    where, params = _where(genres, year_from, year_to, keywords, exclude_id)
    order_sql = ORDERS.get(order, ORDERS["title"])
    limit = max(1, min(int(limit), 50))
    rows = _run(
        f"SELECT {COLUMNS} FROM movies{where} ORDER BY {order_sql} LIMIT %s",
        params + [limit],
    )
    return [_clean(r) for r in rows]


def count_movies(genres=None, year_from=None, year_to=None):
    where, params = _where(genres, year_from, year_to, None, None)
    rows = _run(f"SELECT COUNT(*) AS n FROM movies{where}", params)
    return int(rows[0]["n"])


def all_movies():
    return [_clean(r) for r in _run(f"SELECT {COLUMNS} FROM movies ORDER BY title ASC")]


def catalog_info():
    """Small snapshot used on every request: genres with counts, titles, total."""
    genre_rows = _run(
        "SELECT LOWER(genre) AS genre, COUNT(*) AS n FROM movies "
        "WHERE genre IS NOT NULL AND genre <> '' "
        "GROUP BY LOWER(genre) ORDER BY n DESC, genre ASC"
    )
    title_rows = _run("SELECT id, title FROM movies ORDER BY title ASC")
    genre_counts = [{"genre": r["genre"], "n": int(r["n"])} for r in genre_rows]
    return {
        "genres": [g["genre"] for g in genre_counts],
        "genre_counts": genre_counts,
        "titles": [{"id": r["id"], "title": r["title"] or ""} for r in title_rows],
        "total": len(title_rows),
    }


def _similarity(q, title_norm):
    """How alike a query and a title are (0..1). A short query like 'jhon wick'
    is also compared with every same-length group of words of the title."""
    best = difflib.SequenceMatcher(None, q, title_norm).ratio()
    q_len = len(q.split())
    t_words = title_norm.split()
    if 0 < q_len <= len(t_words):
        for i in range(len(t_words) - q_len + 1):
            window = " ".join(t_words[i:i + q_len])
            ratio = difflib.SequenceMatcher(None, q, window).ratio()
            if len(window) >= 5 and ratio >= 0.8:
                best = max(best, ratio)
    return best


def resolve_title(query):
    """Finds the movie the user means, even with a typo ('jhon wick')."""
    q = _norm(query)
    if not q:
        return None
    movies = all_movies()

    for m in movies:                                   # exact
        if _norm(m["title"]) == q:
            return m

    q_compact = q.replace(" ", "")
    contained = []                                      # one contains the other
    for m in movies:
        t = _norm(m["title"])
        if q in t or t in q or (len(q_compact) >= 5 and q_compact in t.replace(" ", "")):
            contained.append(m)
    if contained:
        return min(contained, key=lambda m: abs(len(_norm(m["title"])) - len(q)))

    scored = sorted(((_similarity(q, _norm(m["title"])), m) for m in movies),
                    key=lambda pair: pair[0], reverse=True)
    return scored[0][1] if scored and scored[0][0] >= 0.6 else None


def suggest_titles(query, n=3):
    """Titles that look a bit like the query, for 'Did you mean ...?'."""
    q = _norm(query)
    if not q:
        return []
    scored = sorted(((_similarity(q, _norm(m["title"])), m["title"]) for m in all_movies()),
                    key=lambda pair: pair[0], reverse=True)
    return [title for score, title in scored[:n] if score >= 0.45]
