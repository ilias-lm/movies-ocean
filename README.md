# 🌊 Movies Ocean

Movies Ocean is a movie streaming website built with HTML, CSS, JavaScript, PHP and MySQL, with an AI-assisted chatbot (Python). It was developed as a project for my internship at 1erSysteme.

## Features

- Home page that loads movies dynamically from a MySQL database
- Login and signup with hashed passwords (`password_hash` / `password_verify`)
- Admin panel to add, edit and delete movies
- Search powered by a JavaScript movie list
- One page per movie (Batman, John Wick, Spider-Man, Star Wars, ...)
- "Ocean Bot" chatbot: a Python (Flask) service that answers questions about the site and movies, using built-in rules and an optional AI API (Groq)

## Tech Stack

| Layer     | Technology                              |
|-----------|-----------------------------------------|
| Frontend  | HTML5, CSS3, JavaScript                 |
| Backend   | PHP (PDO)                               |
| Database  | MySQL (phpMyAdmin)                      |
| Chatbot   | Python, Flask                           |
| Local env | WAMP                                    |

## Screenshots

> Add screenshots here (home page, movie page, admin panel, chatbot).
>
> ## Screenshots

### Home page
![Home page](screenshots/home.png)

### Movie page
![Movie page](screenshots/movie.png)

### Admin panel
![Admin panel](screenshots/admin.png)

### Chatbot
![Chatbot](screenshots/chatbot.png)

## Installation

### 1. Website (WAMP)

1. Install [WAMP](https://www.wampserver.com/) and start all services.
2. Clone the repository into the `www` folder:
   ```bash
   cd C:\wamp64\www
   git clone https://github.com/YOUR-USERNAME/movies-ocean.git
   ```
3. Open phpMyAdmin (`http://localhost/phpmyadmin`), create a database named `movies-ocean`, then import `movies-ocean.sql`.
4. Open `http://localhost/movies-ocean/` and create an account with the signup page.

The PHP files connect with the WAMP defaults (user `root`, empty password). Change them in the PHP files if your setup is different.

### 2. Chatbot (optional)

1. Enable `php_curl` in WAMP and restart Apache.
2. Create a file `bot_secret.txt` next to `chatbot.php` containing a long random string.
3. Start the Python service:
   ```bash
   cd ocean-bot
   python -m venv venv
   venv\Scripts\activate
   pip install -r requirements.txt

   set BOT_SECRET=the-same-string-as-in-bot_secret.txt
   set AI_API_KEY=your-groq-api-key
   python app.py
   ```
   `AI_API_KEY` is optional: without it the bot answers with its built-in rules.

## Project Structure

```
movies-ocean/
├── home.php, Movies.php      # Main pages (movies loaded from the database)
├── login.php, signup.php     # Authentication
├── admin.php                 # Admin panel
├── batman.php, ...           # One page per movie (with its own CSS)
├── movies-database.js        # Movie list used by the search
├── chatbot.php/.js/.css      # Chatbot front end and PHP bridge
├── ocean-bot/                # Python chatbot backend
└── movies-ocean.sql          # Database structure and movie data
```

## Author

Ysk

## Disclaimer

Educational project. Movie titles and images belong to their respective owners.
