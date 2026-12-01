"""
app.py — the Ocean Bot service. Start it with:   python app.py

It listens on 127.0.0.1 only and refuses any request that doesn't carry the
shared secret, so only chatbot.php (which has already checked the user's PHP
session) can talk to it.
"""
import hmac
import logging

from flask import Flask, jsonify, request

import config
import engine

logging.basicConfig(level=logging.INFO, format="%(asctime)s %(levelname)s %(name)s: %(message)s")
log = logging.getLogger("oceanbot")

app = Flask(__name__)


def _authorized():
    sent = request.headers.get("X-Bot-Secret", "")
    return hmac.compare_digest(sent.encode("utf-8"), config.BOT_SECRET.encode("utf-8"))


@app.get("/health")
def health():
    return jsonify(status="ok", ai_enabled=config.ai_enabled())


@app.post("/chat")
def chat():
    if not _authorized():
        return jsonify(error="forbidden"), 403

    data = request.get_json(silent=True)
    if not isinstance(data, dict):
        return jsonify(error="bad request"), 400

    message = str(data.get("message", "")).strip()[:300]
    if not message:
        return jsonify(error="empty message"), 400

    lang_hint = data.get("lang") if data.get("lang") in ("en", "fr", "ar") else "auto"
    username = str(data.get("username", ""))[:50]

    try:
        result = engine.handle(message, data.get("history"), username, lang_hint)
    except Exception:
        log.exception("chat failed")
        return jsonify(error="internal error"), 500

    d = result["debug"]
    log.info("intent=%s understood_by=%s answered_by=%s lang=%s",
             d["intent"], d["understood_by"], d["answered_by"], d["language"])
    return jsonify(result)


if __name__ == "__main__":
    log.info("Ocean Bot service on http://%s:%s  (AI %s)",
             config.BOT_HOST, config.BOT_PORT,
             "ON" if config.ai_enabled() else "OFF - built-in rules only")
    if config.BOT_SECRET == "change-this-secret":
        log.warning("BOT_SECRET is still the default value: change it here AND in chatbot.php")
    app.run(host=config.BOT_HOST, port=config.BOT_PORT, debug=False)
