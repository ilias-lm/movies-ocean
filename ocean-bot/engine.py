"""
engine.py — the whole pipeline of the diagram in one place:

   question -> understand (AI or rules) -> database finds real movies
            -> answer (AI phrasing or template) -> cards + suggestions
"""
import database
import knowledge
import nlu
import responder


def _clean_history(history):
    """Keeps only well-formed recent turns (history comes from the PHP session)."""
    cleaned = []
    for turn in history if isinstance(history, list) else []:
        if (isinstance(turn, dict) and turn.get("role") in ("user", "assistant")
                and isinstance(turn.get("content"), str) and turn["content"].strip()):
            cleaned.append({"role": turn["role"], "content": turn["content"].strip()[:500]})
    return cleaned[-8:]


def execute(intent, catalog):
    """Asks the database for the real data the answer needs."""
    kind = intent["intent"]
    genres = intent["genres"] or None
    year_from, year_to = intent["year_from"], intent["year_to"]
    filtered = bool(genres or year_from is not None or year_to is not None)

    facts = {"intent": kind, "movies": [], "stats": None, "kb": None,
             "notes": [], "base": None, "suggest_titles": []}
    if intent["unknown_genres"]:
        facts["notes"].append({"genres_not_in_catalog": intent["unknown_genres"]})

    if kind == "count_movies":
        facts["stats"] = {
            "total": catalog["total"],
            "matching": database.count_movies(genres, year_from, year_to) if filtered else catalog["total"],
            "filtered": filtered,
            "per_genre": catalog["genre_counts"],
        }

    elif kind == "list_genres":
        facts["stats"] = {"total": catalog["total"], "per_genre": catalog["genre_counts"], "filtered": False}

    elif kind == "list_movies":
        # "horror movies" alone (genre we don't have) must not list the whole catalog
        if filtered or not intent["unknown_genres"]:
            facts["movies"] = database.find_movies(genres, year_from, year_to, limit=20)

    elif kind == "recommend":
        facts["movies"] = database.find_movies(genres, year_from, year_to, order="random", limit=1)
        if not facts["movies"]:
            facts["notes"].append({"no_movie_matches_filters": True})

    elif kind in ("movie_info", "similar_movies"):
        movie = database.resolve_title(intent["title"]) if intent["title"] else None
        if movie is None:
            facts["notes"].append({"movie_not_found": intent["title"] or ""})
            if intent["title"]:
                facts["suggest_titles"] = database.suggest_titles(intent["title"])
        elif kind == "movie_info":
            facts["movies"] = [movie]
        else:
            facts["base"] = movie
            facts["movies"] = database.find_movies([movie["genre"]], order="random", limit=5,
                                                   exclude_id=movie["id"])

    elif kind == "search":
        facts["movies"] = database.find_movies(genres, year_from, year_to,
                                               keywords=intent["keywords"], limit=12)

    elif kind in ("newest", "oldest"):
        facts["movies"] = database.find_movies(genres, year_from, year_to, order=kind, limit=3)

    elif kind == "site_help":
        facts["kb"] = knowledge.get(intent["topic"])
        if intent["title"]:
            movie = database.resolve_title(intent["title"])
            if movie:
                facts["movies"] = [movie]

    return facts


def _card(movie):
    return {
        "title": movie["title"],
        "image": movie["image"],
        "page": movie["page"],
        "year": movie["year"],
        "genre": movie["genre"],
    }


def handle(message, history=None, username="", lang_hint="auto"):
    history = _clean_history(history)
    catalog = database.catalog_info()

    intent = nlu.understand(message, history, catalog, lang_hint)
    lang = intent["language"]

    facts = execute(intent, catalog)
    reply, how = responder.compose(message, intent, facts, history, lang, username, catalog)

    return {
        "reply": reply,
        "movies": [_card(m) for m in facts["movies"][:20]],
        "suggestions": responder.make_suggestions(intent, facts, lang, catalog),
        "debug": {"intent": intent["intent"], "understood_by": intent["source"],
                  "answered_by": how, "language": lang},
    }
