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
    <title>Spider-Man Brand New Day | Movies Ocean</title>
    <link rel="stylesheet" href="spiderman.css" />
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
          <img src="spooderman.png" class="spooderman" />
          <img src="sman.gif" class="sman-gif" />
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
      <img src="SPIDER-MAN BRAND NEW DAY.webp" alt="SPIDERMAN BRAND NEW DAY" />
    </div>
    <div class="content">
      <div class="header">
        <h1>Spider-Man Brand New Day</h1>
        <div class="tags">
          <p id="p1">PG-13</p>
          <p id="p2">2h 25m</p>
          <p id="p3">2026</p>
        </div>
      </div>
      <div class="body">
        <p id="p4">
          Four years after erasing everyone's memories of his existence in No
          Way Home, a isolated Peter Parker has dedicated himself entirely to
          being a full-time Spider-Man. However, as the intense pressures of
          non-stop crime-fighting trigger a dangerous physical evolution, Peter
          must confront a rising, formidable new threat tied to a strange
          pattern of crimes across New York City.
        </p>
      </div>
      <div class="footer">
        <a
          href="video-player.html?movie=tt22084616"
          class="btn btn-accent"
          id="watch-button"
          ><span class="play-icon material-symbols-outlined"> play_arrow </span
          >Watch Now</a
        >
        <a
          href="https://youtu.be/62bIsvRcPv0"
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
            "linear-gradient(to bottom,rgb(5, 78, 214), red)";
        }
      }, 10);
    </script>
    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
  </body>
</html>
