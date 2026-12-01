<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: Login.html");
    exit();
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>The Furious | Movies Ocean</title>
    <link rel="stylesheet" href="thefurious.css" />
    <link rel="stylesheet" href="homes.css" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=search,play_arrow"
    />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css"
    />
  </head>
  <body>
    <div class="navbar">
      <a href="home.php"><img src="logo.png" alt="Movies-Ocean" class="logo" /></a>
      <div class="links">
        <nav>
          <a href="home.php" class="link">Home</a>
          <a href="Movies.php" class="link">Movies</a>
          <a href="About.php" class="link">About</a>
        </nav>
      </div>
      <form onsubmit="return false;" class="search-wrapper">
        <span class="navbar-icon material-symbols-outlined"> search </span>
        <input
          type="search"
          id="searchInput"
          class="navbar-input"
          placeholder="Search..."
          autocomplete="off"
        />
        <div id="searchResults"></div>
      </form>
    </div>
    <div class="pic">
  <div class="container">
    <div class="poster">
      <img src="thefourious.webp" alt="THE FURIOUS" />
    </div>
    <div class="content">
      <div class="header">
        <img src="thefuriouslogo.png" alt="THE FURIOUS" class="thefurious-logo" />
        <div class="tags">
          <p id="p1">R</p>
          <p id="p2">1h 53m</p>
          <p id="p3">2026</p>
        </div>
      </div>
      <div class="body">
        <p id="p4">
          After the daughter of Wang Wei (Xie Miao) is kidnapped by a criminal
          network and he receives no help from the corrupt police, Wei sets out
          on a rampage to find her himself. His only ally is Navin (Joe Taslim)
          - a relentless journalist whose wife has mysteriously disappeared.
          Fueled by a furious vengeance, the unlikely duo ruthlessly fights
          against the kidnappers in this explosive martial arts showdown.
        </p>
      </div>
      <div class="footer">
        <a
          href="video-player.html?movie=tt33311069"
          class="btn btn-accent"
          id="watch-button"
          ><span class="play-icon material-symbols-outlined"> play_arrow </span
          >Watch Now</a
        >
        <a
          href="https://youtu.be/Avky8dVaqAI"
          class="btn btn-secondary"
          id="watch-tariler"
          target="_blank"
          ><i class="fab fa-youtube"></i>Watch Trailer</a
        >
      </div>
    </div>
  </div>
</div>
    </div>
    <script>
      setTimeout(function () {
        const navbar = document.getElementsByClassName("navbar")[0];
        if (navbar) {
          navbar.style.background =
            "linear-gradient(to bottom,#2344d8, #1a37b9, #0b0281)";
        }
      }, 10);
    </script>
    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
  </body>
</html>
