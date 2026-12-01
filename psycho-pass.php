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
    <title>Psycho-Pass Providence | Movies Ocean</title>
    <link rel="stylesheet" href="psycho-pass.css" />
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
          <img src="psp.png" class="psp-gif" />
          <img src="psp1.png" class="psp1-gif" />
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
          <img src="psychopass.webp" alt="PSYCHO-PASS" />
      </div>
        <div class="content">
        <div class="header">
          <h1>Psycho-Pass Providence</h1>
          <div class="tags">
            <p id="p1">R14+</p>
            <p id="p2">120m</p>
            <p id="p3">2023</p>
          </div>
        </div>
        <div class="body"><p id="p4">
          Set in January 2118, Psycho-Pass: Providence follows Chief Inspector
          Akane Tsunemori as she investigates the murder of Professor Stronskaya
          aboard a foreign vessel. Reunited with former fugitive Shinya Kogami,
          Akane must track down the "Stronskaya Papers"—a dangerous research
          document targeted by the paramilitary group Peacebreakers that
          threatens to dismantle Japan's government and the Sibyl System.
        </p>
      </div>
      <div class="footer">
          <a
          href="video-player.html?movie=tt26224944"
          class="btn btn-accent"
          id="watch-button"
          ><span class="play-icon material-symbols-outlined"> play_arrow </span
          >Watch Now</a
          >
          <a
          href="https://youtu.be/UOJbcihluGc"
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
            "linear-gradient(to right,#000, #6868b1, #000)";
        }
      }, 10);
    </script>
    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
  </body>
</html>
