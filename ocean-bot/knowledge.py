"""
knowledge.py — what the bot knows about HOW THE SITE WORKS (not about movies:
movies always come from the database).

Add your own entries: an id, a few regex patterns (written WITHOUT accents and
punctuation, in lowercase) and the answer in English and French.
Only write facts that are really true for your site — the bot repeats them.
"""
import re

# Order matters: when two entries match equally, the first one wins.
FAQ = [
    {
        "id": "trailer",
        "patterns": [r"\btrailers?\b", r"\bbandes? annonces?\b", r"\bteasers?\b", r"\byoutube\b"],
        "en": "Every movie page has a “Watch Trailer” button. It opens the official trailer on YouTube.",
        "fr": "Chaque page de film a un bouton « Watch Trailer ». Il ouvre la bande-annonce officielle sur YouTube.",
    },
    {
        "id": "how_to_watch",
        "patterns": [
            r"\bhow\b.{0,30}\b(watch|stream|play)\b",
            r"\bwhere\b.{0,30}\b(watch|stream)\b",
            r"\bwatch now\b",
            r"\b(start|launch|play) (a|the|this|that)? ?(movie|film)\b",
            r"\bcomment\b.{0,30}\b(regarder|visionner|lire|voir)\b",
            r"\bou\b.{0,30}\b(regarder|visionner)\b",
        ],
        "en": "To watch a movie: 1) log in (or create an account), 2) click a movie poster on the home page or find it with the search bar, 3) on the movie page press “Watch Now”. You can also press “Watch Trailer” to see the trailer on YouTube.",
        "fr": "Pour regarder un film : 1) connectez-vous (ou créez un compte), 2) cliquez sur l'affiche d'un film sur la page d'accueil ou trouvez-le avec la barre de recherche, 3) sur la page du film, appuyez sur « Watch Now ». Vous pouvez aussi appuyer sur « Watch Trailer » pour voir la bande-annonce sur YouTube.",
    },
    {
        "id": "search",
        "patterns": [
            r"\bhow\b.{0,30}\b(search|find|look for)\b",
            r"\bsearch (bar|box)\b",
            r"\bbarre de recherche\b",
            r"\bcomment\b.{0,30}\b(chercher|rechercher|trouver)\b",
        ],
        "en": "Use the search bar at the top of the page: type a title and the matching movies appear as you type. You can also just ask me, for example “Tell me about John Wick”.",
        "fr": "Utilisez la barre de recherche en haut de la page : tapez un titre et les films correspondants apparaissent pendant la saisie. Vous pouvez aussi me demander directement, par exemple « Parle-moi de John Wick ».",
    },
    {
        "id": "signup",
        "patterns": [
            r"\bsign ?up\b", r"\bregister\b", r"\bcreate (an |a )?(new )?account\b",
            r"\bnew account\b", r"\binscri(re|ption|s)\b", r"\bcreer un compte\b",
        ],
        "en": "To create an account, open the login page and click the link under “Don't have an account?”. Choose a username, enter your email and a password, then submit. You'll be taken to the home page right away.",
        "fr": "Pour créer un compte, ouvrez la page de connexion et cliquez sur le lien sous « Don't have an account ? ». Choisissez un nom d'utilisateur, saisissez votre e-mail et un mot de passe, puis validez. Vous arriverez directement sur la page d'accueil.",
    },
    {
        "id": "logout",
        "patterns": [r"\blog ?out\b", r"\bsign out\b", r"\bdeconnect\w*", r"\bse deconnecter\b"],
        "en": "Press the “Log out” button in the navigation bar.",
        "fr": "Appuyez sur le bouton « Log out » dans la barre de navigation.",
    },
    {
        "id": "forgot_password",
        "patterns": [
            r"\b(forgot|forgotten|lost|reset|change)\b.{0,20}\bpassword\b",
            r"\bmot de passe\b.{0,20}\b(oublie|perdu|reinitialiser|changer)\b",
            r"\boublie\b.{0,20}\bmot de passe\b",
        ],
        "en": "Password reset isn't available yet. If you can't log in, you can create a new account with another email.",
        "fr": "La réinitialisation du mot de passe n'est pas encore disponible. Si vous ne pouvez pas vous connecter, vous pouvez créer un nouveau compte avec une autre adresse e-mail.",
    },
    {
        "id": "login",
        "patterns": [
            r"\blog ?in\b", r"\bsign in\b", r"\bse connecter\b", r"\bconnexion\b",
            r"\bcan t (log|sign)\b",
        ],
        "en": "On the login page, enter your email and password and press “Log in”. No account yet? Use the link under the form to create one.",
        "fr": "Sur la page de connexion, saisissez votre e-mail et votre mot de passe puis appuyez sur « Log in ». Pas encore de compte ? Utilisez le lien sous le formulaire pour en créer un.",
    },
    {
        "id": "account_needed",
        "patterns": [
            r"\b(do i need|need) (an |a )?account\b",
            r"\bwhy\b.{0,20}\b(have to|must i|do i need)\b.{0,15}\blog ?in\b",
            r"\bbesoin d un compte\b", r"\bsans compte\b",
        ],
        "en": "Yes — Movies Ocean is for logged-in members. If you open a page without being logged in, you're sent to the login page. Creating an account is quick: a username, an email and a password.",
        "fr": "Oui — Movies Ocean est réservé aux membres connectés. Si vous ouvrez une page sans être connecté, vous êtes redirigé vers la page de connexion. Créer un compte est rapide : un nom d'utilisateur, un e-mail et un mot de passe.",
    },
    {
        "id": "admin",
        "patterns": [
            r"\b(add|upload|edit|delete|remove|modify)\b.{0,25}\b(movie|film)s?\b",
            r"\badmin(istrator)?\b",
            r"\b(ajouter|supprimer|modifier)\b.{0,25}\bfilms?\b",
        ],
        "en": "Only the administrator account can add, edit or delete movies. Regular members can browse the catalog, read descriptions, and watch movies and trailers.",
        "fr": "Seul le compte administrateur peut ajouter, modifier ou supprimer des films. Les membres peuvent parcourir le catalogue, lire les descriptions et regarder les films et les bandes-annonces.",
    },
    {
        "id": "unavailable_info",
        "patterns": [
            r"\b(price|prices|pricing|cost|costs|free|subscription|subscribe|premium|paid|payment)\b",
            r"\b(subtitles?|captions?|quality|hd|4k|1080p|download|offline|chromecast|smart tv)\b",
            r"\b(prix|gratuit|payant|abonnement|sous titres?|qualite|telecharger)\b",
        ],
        "en": "I don't have information about pricing, subscriptions, subtitles, video quality or supported devices. I can tell you about the movies in the catalog and how to use the site — ask me about genres, recommendations, or how to watch a movie.",
        "fr": "Je n'ai pas d'informations sur les tarifs, les abonnements, les sous-titres, la qualité vidéo ou les appareils compatibles. Je peux vous parler des films du catalogue et de l'utilisation du site — demandez-moi les genres, une recommandation ou comment regarder un film.",
    },
    {
        "id": "about_site",
        "patterns": [
            r"\bmovies ocean\b",
            r"\babout (the |this )?(site|website|platform)\b",
            r"\bparle moi (du|de la) (site|plateforme)\b",
            r"\bwhat (is|s)\b.{0,10}\b(this|the) (site|website|platform)\b",
            r"\b(qu est ce que|c est quoi)\b.{0,15}\b(site|plateforme)\b",
        ],
        "en": "Movies Ocean is a movie streaming website. The catalog is organized by genre, and every movie has its own page with a poster, a description and “Watch Now” / “Watch Trailer” buttons. Ask me how many movies there are, which genres exist, or for a recommendation!",
        "fr": "Movies Ocean est un site de streaming de films. Le catalogue est organisé par genre, et chaque film a sa propre page avec une affiche, une description et les boutons « Watch Now » / « Watch Trailer ». Demandez-moi combien il y a de films, quels genres existent, ou une recommandation !",
    },
]

IDS = [entry["id"] for entry in FAQ]
_COMPILED = [(entry, [re.compile(p) for p in entry["patterns"]]) for entry in FAQ]


def match(clean_text):
    """Returns the id of the best matching entry for an already-normalised text."""
    best_id, best_score = None, 0
    for entry, patterns in _COMPILED:
        score = sum(1 for p in patterns if p.search(clean_text))
        if score > best_score:
            best_id, best_score = entry["id"], score
    return best_id


def get(topic_id):
    for entry in FAQ:
        if entry["id"] == topic_id:
            return entry
    return None


def describe_for_ai():
    """One line per topic, used in the AI understanding prompt."""
    return "\n".join(f"- {e['id']}" for e in FAQ)
