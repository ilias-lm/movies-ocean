
/* chatbot.js — Ocean Bot widget for Movies Ocean */
(function () {
  "use strict";

  const ENDPOINT = "chatbot.php";
  const HISTORY_KEY = "oceanBotHistory";
  const OPEN_KEY = "oceanBotOpen";

  const WELCOME =
    "Hi! I'm Ocean Bot 🎬 Ask me for a recommendation, a genre, or about any movie on the site.";

  const CHIPS = [
    "Recommend a movie",
    "Action movies",
    "Animation movies",
    "New releases",
    "Show all movies"
  ];

  // ---------- Build the widget ----------
  const root = document.createElement("div");

  root.innerHTML =
    '<button id="oc-toggle" type="button" aria-label="Open chat" aria-controls="oc-window" aria-expanded="false">' +
      '<span class="oc-robot-wrap" aria-hidden="true">' +
        '<span class="oc-robot-shadow"></span>' +
        '<span class="oc-robot">' +
          '<span class="oc-antenna"></span>' +
          '<span class="oc-robot-head">' +
            '<span class="oc-ear oc-ear-left"></span>' +
            '<span class="oc-ear oc-ear-right"></span>' +
            '<span class="oc-eye oc-eye-left"></span>' +
            '<span class="oc-eye oc-eye-right"></span>' +
            '<span class="oc-mouth"></span>' +
          '</span>' +
          '<span class="oc-robot-body">' +
            '<span class="oc-core"></span>' +
            '<span class="oc-arm oc-arm-left"></span>' +
            '<span class="oc-arm oc-arm-right"></span>' +
          '</span>' +
        '</span>' +
      '</span>' +
      '<span class="oc-robot-hint">Chat with me!</span>' +
    '</button>' +

    '<section id="oc-window" aria-label="Ocean Bot chat" aria-hidden="true">' +
      '<header class="oc-header">' +
        '<div><strong>Ocean Bot</strong><small>Your movie guide</small></div>' +
        '<button id="oc-close" type="button" aria-label="Close chat">✕</button>' +
      '</header>' +
      '<div id="oc-messages"></div>' +
      '<div id="oc-chips"></div>' +
      '<form id="oc-form" autocomplete="off">' +
        '<input id="oc-input" type="text" maxlength="300" placeholder="Ask about a movie…" aria-label="Your message" />' +
        '<button type="submit" aria-label="Send">➤</button>' +
      '</form>' +
    '</section>';

  // Prevent duplicate widget initialization.
  if (document.getElementById("oc-window")) return;

  document.body.appendChild(root);

  const toggle = document.getElementById("oc-toggle");
  const win = document.getElementById("oc-window");
  const closeBtn = document.getElementById("oc-close");
  const messages = document.getElementById("oc-messages");
  const chips = document.getElementById("oc-chips");
  const form = document.getElementById("oc-form");
  const input = document.getElementById("oc-input");
  const sendBtn = form.querySelector("button");

  // ---------- Chat history ----------
  let history = [];

  try {
    history = JSON.parse(sessionStorage.getItem(HISTORY_KEY)) || [];
    if (!Array.isArray(history)) history = [];
  } catch (e) {
    history = [];
  }

  function saveHistory() {
    try {
      history = history.slice(-40);
      sessionStorage.setItem(HISTORY_KEY, JSON.stringify(history));
    } catch (e) {
      // Storage unavailable.
    }
  }

  // ---------- Helpers ----------
  function scrollDown() {
    messages.scrollTop = messages.scrollHeight;
  }

  function safeUrl(url) {
    url = String(url || "").trim();

    if (!url) return "";

    if (/^(javascript|data|vbscript):/i.test(url)) {
      return "";
    }

    if (/^https?:\/\//i.test(url)) {
      return url;
    }

    if (url.startsWith("//")) {
      return "";
    }

    if (
      url.startsWith("/") ||
      url.startsWith("./") ||
      url.startsWith("../")
    ) {
      return url;
    }

    if (!/^[a-z][a-z0-9+.-]*:/i.test(url)) {
      return url;
    }

    return "";
  }

  // ---------- Render messages and movie posters ----------
  function renderMessage(from, text, movies) {
    const bubble = document.createElement("div");

    bubble.className =
      "oc-msg " + (from === "user" ? "oc-user" : "oc-bot");

    bubble.textContent = text || "";

    messages.appendChild(bubble);

    if (Array.isArray(movies) && movies.length > 0) {
      const row = document.createElement("div");
      row.className = "oc-cards";

      movies.forEach(function (m) {
        if (!m || typeof m !== "object") return;

        const a = document.createElement("a");
        a.className = "oc-card";

        const page = safeUrl(m.page);
        a.href = page || "#";

        const img = document.createElement("img");

        const poster = safeUrl(
          m.image || m.poster || m.image_url || m.poster_url
        );

        img.alt = (m.title || "Movie") + " poster";
        img.loading = "lazy";

        if (poster) {
          img.src = new URL(poster, document.baseURI).href;

          img.onerror = function () {
            console.error("Ocean Bot poster failed:", img.src);
            img.removeAttribute("src");
            img.classList.add("oc-poster-missing");
            img.alt = "Poster unavailable";
          };
        } else {
          img.classList.add("oc-poster-missing");
          img.alt = "Poster unavailable";
        }

        const label = document.createElement("span");

        label.textContent =
          (m.title || "Untitled movie") +
          (m.year ? " (" + m.year + ")" : "");

        a.appendChild(img);
        a.appendChild(label);
        row.appendChild(a);
      });

      if (row.children.length > 0) {
        messages.appendChild(row);
      }
    }

    scrollDown();
  }

  function addMessage(from, text, movies) {
    movies = Array.isArray(movies) ? movies : [];

    history.push({
      from: from,
      text: text,
      movies: movies
    });

    saveHistory();
    renderMessage(from, text, movies);
  }

  // ---------- Typing animation ----------
  function showTyping() {
    const dots = document.createElement("div");

    dots.className = "oc-msg oc-bot oc-typing";
    dots.innerHTML = "<span></span><span></span><span></span>";

    messages.appendChild(dots);
    scrollDown();

    return dots;
  }

  // ---------- Send messages to chatbot.php ----------
  let waiting = false;

  async function send(text) {
    text = String(text || "").trim();

    if (!text || waiting) return;

    waiting = true;
    sendBtn.disabled = true;

    addMessage("user", text);
    input.value = "";

    const typing = showTyping();

    try {
      const res = await fetch(ENDPOINT, {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({
          message: text
        }),
        credentials: "same-origin"
      });

      const data = await res.json();

      typing.remove();

      if (!res.ok) {
        throw new Error(data.error || "Request failed");
      }

      addMessage(
        "bot",
        data.reply || "Hmm, I have nothing to say about that.",
        data.movies || []
      );

    } catch (e) {
      typing.remove();

      addMessage(
        "bot",
        e && e.message
          ? e.message
          : "Sorry, I can't reach the server right now. Is WAMP running?"
      );
    }

    waiting = false;
    sendBtn.disabled = false;
    input.focus();
  }

  // ---------- Open and close chat ----------
  function setOpen(open) {
    win.classList.toggle("oc-open", open);

    win.setAttribute("aria-hidden", open ? "false" : "true");
    toggle.classList.toggle("oc-launcher-open", open);

    toggle.setAttribute(
      "aria-label",
      open ? "Close chat" : "Open chat"
    );

    toggle.setAttribute("aria-expanded", open ? "true" : "false");

    try {
      sessionStorage.setItem(OPEN_KEY, open ? "1" : "0");
    } catch (e) {
      // Ignore storage errors.
    }

    if (open) {
      scrollDown();
      input.focus();
    }
  }

  toggle.addEventListener("click", function () {
    setOpen(!win.classList.contains("oc-open"));
  });

  closeBtn.addEventListener("click", function () {
    setOpen(false);
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && win.classList.contains("oc-open")) {
      setOpen(false);
    }
  });

  form.addEventListener("submit", function (e) {
    e.preventDefault();
    send(input.value);
  });

  // ---------- Quick suggestion buttons ----------
  CHIPS.forEach(function (label) {
    const b = document.createElement("button");

    b.type = "button";
    b.textContent = label;

    b.addEventListener("click", function () {
      send(label);
    });

    chips.appendChild(b);
  });

  // ---------- Restore chat history ----------
  if (history.length === 0) {
    addMessage("bot", WELCOME);
  } else {
    // Clear the container before restoring saved messages.
    messages.replaceChildren();

    history.forEach(function (m) {
      renderMessage(m.from, m.text, m.movies);
    });
  }

  // ---------- Restore open/closed state ----------
  let wasOpen = false;

  try {
    wasOpen = sessionStorage.getItem(OPEN_KEY) === "1";
  } catch (e) {
    wasOpen = false;
  }

  setOpen(wasOpen);

})();
