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
    <title>About | Movies Ocean</title>
    <link rel="stylesheet" href="About.css" />
    <link rel="stylesheet" href="homes.css" />
    <link rel="stylesheet" href="chatbot.css">
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=search"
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
          <a href="logout.php" class="link">Log out</a>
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
    <div class="about-sec">
      
      <img
        src="wp14779436-movies-desktop-wallpapers.jpg"
        alt="Movies Ocean About section"
        class="imgbout"
      />
      <p class="about">
        From classic reels to the latest releases — Movies Ocean brings every
        story to your screen.So grab your popcorn, dim the lights, and dive into a
        library built for everyone who's ever fallen in love with the magic of
        movies.
      </p>

    </div>
    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
    <script src="chatbot.js"></script>
  </body>
</html>
