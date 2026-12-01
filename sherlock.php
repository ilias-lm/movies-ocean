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
    <title>Sherlock Holmes | Movies Ocean</title>
    <link rel="stylesheet" href="sherlock.css" />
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
      <img src="sherlockholmes.webp" alt="SHERLOCK HOLMES" />
    </div>
    <div class="content">
      <div class="header">
        <img src="sherlocklogo.png" alt="SHERLOCK HOLMES" class="sherlock-logo" />
        <div class="tags">
          <p id="p1">PG-13</p>
          <p id="p2">2h 8m</p>
          <p id="p3">2009</p>
        </div>
      </div>
      <div class="body">
        <p id="p4">
          Directed by Guy Ritchie, Sherlock Holmes stars Robert Downey Jr. as
          the master detective and Jude Law as Dr. Watson. Using sharp
          observation, brilliant deduction, and bare-knuckle fighting, Holmes
          and Watson tackle a deadly new threat to London that tests their
          skills like never before.
        </p>
      </div>
      <div class="footer">
        <a
          href="video-player.html?movie=tt0988045"
          class="btn btn-accent"
          id="watch-button"
          ><span class="play-icon material-symbols-outlined"> play_arrow </span
          >Watch Now</a
        >
        <a
          href="https://youtu.be/iKUzhzustok"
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
            "linear-gradient(to bottom,#2b1c1c, #141010, #000000)";
        }
      }, 10);
    </script>
    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
  </body>
</html>
