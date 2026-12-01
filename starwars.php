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
    <title>Star Wars: The Mandalorian & Grogu | Movies Ocean</title>
    <link rel="stylesheet" href="starwars.css" />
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
          <img src="starw2.gif" class="starw2-gif" />
          <img src="starw1.png" class="starw1-gif" />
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
      <img src="starwars.webp" alt="STAR WARS" />
    </div>
    <div class="content">
      <div class="header">
        <img src="starwarslogo.png" alt="STAR WARS" class="starwars-logo" />
        <div class="tags">
          <p id="p1">PG-13</p>
          <p id="p2">2h 12m</p>
          <p id="p3">2026</p>
        </div>
      </div>
      <div class="body">
        <p id="p4">
          Set after the fall of the Empire, Star Wars: The Mandalorian and Grogu
          follows legendary bounty hunter Din Djarin and his apprentice Grogu as
          they assist the New Republic in securing the galaxy against scattered
          Imperial warlords. Directed by Jon Favreau, the film stars Pedro
          Pascal and Sigourney Weaver, with voice performances by Martin
          Scorsese and Jeremy Allen White.
        </p>
      </div>
      <div class="footer">
        <a
          href="video-player.html?movie=tt30825738"
          class="btn btn-accent"
          id="watch-button"
          ><span class="play-icon material-symbols-outlined"> play_arrow </span
          >Watch Now</a
        >
        <a
          href="https://youtu.be/IHWlvwu8t1w"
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
            "linear-gradient(to top,#d6a948, #e4a450fb, #a15725)";
        }
      }, 10);
    </script>
    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
  </body>
</html>
