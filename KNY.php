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
    <title>Kimetsu No Yaiba Infinity Castle | Movies Ocean</title>
    <link rel="stylesheet" href="KNY.css" />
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
          <img src="knyaiba.gif" class="knyaiba-gif" />
          <img src="knyaibaa.gif" class="knyaibaa-gif" />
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
      <img src="kimetsu.webp" alt="DEMON SLAYER" />
    </div>
    <div class="content">
      <div class="header">
        <h1>Demon Slayer: Kimetsu No Yaiba Infinity Castle</h1>
        <div class="tags">
          <p id="p1">PG-13</p>
          <p id="p2">2h 35m</p>
          <p id="p3">2025</p>
        </div>
      </div>
      <div class="body">
        <p id="p4">
          Part 1 of the film trilogy follows Tanjiro Kamado and the Demon Slayer
          Corps as they are plunged into the Infinity Castle by Muzan Kibutsuji.
          Following the Hashira Training, the ultimate war between the Demon
          Slayers and the demons officially begins inside the enemy's
          stronghold.
        </p>
      </div>
      <div class="footer">
        <a
          href="video-player.html?movie=tt32820897"
          class="btn btn-accent"
          id="watch-button"
          ><span class="play-icon material-symbols-outlined"> play_arrow </span
          >Watch Now</a
        >
        <a
          href="https://youtu.be/x7uLutVRBfI"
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
            "linear-gradient(#1003be, #1548b4, #0214b4)";
        }
      }, 10);
    </script>
    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
  </body>
</html>
