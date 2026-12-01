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
    <title>Jujutsu Kaisen 0 | Movies Ocean</title>
    <link rel="stylesheet" href="jujutsukaisen.css" />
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

          <img src="jjk3.png" class="jjk3-gif" />
          <img src="jjk4.png" class="jjk4-gif" />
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
      <img src="jujutsu kaisen.webp" alt="JJK" />
    </div>
    <div class="content">
      <div class="header">
        <h1>Jujutsu Kaisen 0</h1>
        <div class="tags">
          <p id="p1">PG-13</p>
          <p id="p2">1h 45m</p>
          <p id="p3">2021</p>
        </div>
      </div>
      <div class="body">
        <p id="p4">
          Yuta Okkotsu is a nervous high school student who is suffering from a
          serious problem—his childhood friend Rika has turned into a curse and
          won't leave him alone. Since Rika is no ordinary curse, his plight is
          noticed by Satoru Gojo, a teacher at Jujutsu High, a school where
          fledgling exorcists learn how to combat curses. Gojo convinces Yuta to
          enroll, but can he learn enough in time to confront the curse that
          haunts him?
        </p>
      </div>
      <div class="footer">
        <a
          href="video-player.html?movie=tt14331144"
          class="btn btn-accent"
          id="watch-button"
          ><span class="play-icon material-symbols-outlined"> play_arrow </span
          >Watch Now</a
        >
        <a
          href="https://youtu.be/BllZmZQ3slE"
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
            "linear-gradient(to right,#2b0235 20%, #ffffff 40%)";
        }
      }, 10);
    </script>
    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
  </body>
</html>
