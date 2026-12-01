"""
ai_service.py — the "AI service" box. Talks to any OpenAI-compatible API (Groq by default).

The AI is used for two things only:
  1. understanding a question  -> returns a small JSON (intent + filters)
  2. phrasing an answer        -> from facts the database already found
It never touches the database and never decides which movies exist.
"""
import json
import logging
import re

import requests

import config

log = logging.getLogger("oceanbot.ai")


class AIError(Exception):
    """Raised when the AI service is disabled, unreachable or answers badly."""



def chat(messages, max_tokens=300, temperature=0.2, json_mode=False):
    if not config.ai_enabled():
        raise AIError("AI is disabled (no API key)")

    payload = {
        "model": config.AI_MODEL,
        "messages": messages,
        "max_completion_tokens": max(1024, max_tokens),
        "temperature": temperature,
    }

    # GPT-OSS needs room for internal reasoning.
    if "gpt-oss" in config.AI_MODEL.lower():
        payload["reasoning_effort"] = "low"

    if json_mode:
        payload["response_format"] = {"type": "json_object"}

    try:
        response = requests.post(
            config.AI_API_URL,
            headers={
                "Authorization": "Bearer " + config.AI_API_KEY,
                "Content-Type": "application/json",
            },
            json=payload,
            timeout=config.AI_TIMEOUT,
        )
    except requests.RequestException as exc:
        raise AIError(f"network error: {exc}") from exc

    if response.status_code != 200:
        raise AIError(f"HTTP {response.status_code}: {response.text[:200]}")

    try:
        data = response.json()
        choice = data["choices"][0]
        message = choice["message"]
        content = message.get("content") or ""

        if not content.strip():
            log.warning(
                "Groq returned empty content. finish_reason=%s usage=%s",
                choice.get("finish_reason"),
                data.get("usage"),
            )
            raise AIError("empty answer from Groq")

        return content.strip()

    except (KeyError, IndexError, ValueError, TypeError) as exc:
        raise AIError("unexpected response format") from exc



def extract_json(text):
    """Parses the JSON object in the AI's answer (tolerates ```json fences)."""
    try:
        return json.loads(text)
    except (ValueError, TypeError):
        pass
    match = re.search(r"\{.*\}", text or "", re.DOTALL)
    if match:
        try:
            return json.loads(match.group(0))
        except ValueError:
            pass
    raise AIError("the AI did not return valid JSON")
