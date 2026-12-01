"""
config.py — every setting of the Ocean Bot service in one place.

Each value can also be set with an environment variable of the same name,
which is the safest way to keep secrets out of your files.
"""
import os


def _env(name, default):
    return os.environ.get(name, default)


# ---------------------------------------------------------------
# Movie database (same values as in your PHP files)
# ---------------------------------------------------------------
DB_HOST = _env("DB_HOST", "127.0.0.1")
DB_PORT = int(_env("DB_PORT", "3306"))
DB_NAME = _env("DB_NAME", "movies-ocean")
DB_USER = _env("DB_USER", "root")
DB_PASSWORD = _env("DB_PASSWORD", "")

# ---------------------------------------------------------------
# This service (only reachable from your own computer)
# ---------------------------------------------------------------
BOT_HOST = "127.0.0.1"
BOT_PORT = int(_env("BOT_PORT", "5005"))

# Shared secret: chatbot.php sends it with every request, the service refuses
# anything without it. It MUST be identical in chatbot.php. Change it!
BOT_SECRET = _env("BOT_SECRET", "change-this-secret")
AI_API_KEY = _env("AI_API_KEY", "")
AI_API_URL = _env("AI_API_URL", "https://api.groq.com/openai/v1/chat/completions")
AI_MODEL = _env("AI_MODEL", "openai/gpt-oss-120b")
AI_TIMEOUT = float(_env("AI_TIMEOUT", "12"))

USE_AI_FOR_UNDERSTANDING = True   # AI reads the question and extracts the intent
USE_AI_FOR_ANSWERS = True         # AI phrases the final answer from database facts


def ai_enabled():
    return bool(AI_API_KEY.strip())
