<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: Login.html");
    exit();
}

$host   = "localhost";
$port   = "3306";
$dbname = "movies-ocean";
$user   = "root";
$pass   = "";

$conn = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $pass);
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$animation = $conn->query("SELECT * FROM movies WHERE genre = 'animation'")->fetchAll(PDO::FETCH_ASSOC);
$action    = $conn->query("SELECT * FROM movies WHERE genre = 'action'")->fetchAll(PDO::FETCH_ASSOC);
$new       = $conn->query("SELECT * FROM movies WHERE genre = 'new'")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
  <head>
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="movies.css" />
    <link
      rel="stylesheet"
      href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=search"
    />
    <title>Home | Movies Ocean</title>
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
          <a href="logout.php" class="logout">Log out</a>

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
      </form>
    </div>
    <br />
    <p class="welcome-message">
      <?php if (isset($_SESSION['just_logged_in']) && $_SESSION['just_logged_in']): ?>
        Welcome back, <span class="welcome-user"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
      <?php else: ?>
        Welcome, <span class="welcome-user"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
      <?php endif; ?>
    </p>
    <script>
      setTimeout(function () {
        const welcomeMsg = document.getElementsByClassName("welcome-message")[0];
        if (welcomeMsg) {
          welcomeMsg.style.transition = "opacity 1s ease";
          welcomeMsg.style.opacity = "0";
          setTimeout(function () {
            welcomeMsg.style.display = "none";
          }, 1000);
        }
      }, 10000);
    </script>

    <div class="animation">
      <h4>Animation</h4>
      <div class="posters3">
        <?php foreach ($animation as $movie): ?>
          <a href="<?php echo htmlspecialchars($movie['page']); ?>">
            <img src="<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" />
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <br />

    <div class="action">
      <h4>Action</h4>
      <div class="posters2">
        <?php foreach ($action as $movie): ?>
          <a href="<?php echo htmlspecialchars($movie['page']); ?>">
            <img src="<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" />
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <br />

    <div class="new">
      <h4>New Releases</h4>
      <div class="posters1">
        <?php foreach ($new as $movie): ?>
          <a href="<?php echo htmlspecialchars($movie['page']); ?>">
            <img src="<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" />
          </a>
        <?php endforeach; ?>
      </div>
    </div>
    <br />

    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
    
  </body>
</html>