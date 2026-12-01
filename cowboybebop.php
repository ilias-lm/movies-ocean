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
    <title>Cowboy Bebop: The movie | Movies Ocean</title>
    <link rel="stylesheet" href="cowboybebop.css" />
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
          <img src="cb.gif" class="cb-gif" />
          <img src="cbb.gif" class="cbb-gif" />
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
      <img src="cowboybebop.webp" alt="COWBOY BEBOP" />
    </div>
    <div class="content">
      <div class="header">
        <h1>Cowboy Bebop: The Movie</h1>
        <div class="tags">
          <p id="p1">R</p>
          <p id="p2">1h 55m</p>
          <p id="p3">2003</p>
        </div>
      </div>
      <div class="body">
        <p id="p4">
          Set on Mars days before Halloween 2071, Cowboy Bebop: The Movie
          follows Spike Spiegel and the crew of the Bebop as they hunt down a
          terrorist who unleashed a lethal virus on Highway One. Driven by a
          massive bounty and the threat of a larger biochemical attack, the crew
          faces their deadliest adversary yet in a high-stakes race to save the
          planet.
        </p>
      </div>
      <div class="footer">
        <a
          href="video-player.html?movie=tt0275277"
          class="btn btn-accent"
          id="watch-button"
          ><span class="play-icon material-symbols-outlined"> play_arrow </span
          >Watch Now</a
        >
        <a
          href="https://youtu.be/fgmZvLgVS24"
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
          navbar.style.background = "linear-gradient(brown,black)";
        }
      }, 10);
    </script>
    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
  </body>
</html>
