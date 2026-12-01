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

$movies = $conn->query("SELECT * FROM movies ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="en">
  <head>
    <link rel="stylesheet" href="homes.css" />
    <link rel="stylesheet" href="movies.css" />
    <link rel="stylesheet" href="chatbot.css">
    <link
  rel="stylesheet"
  href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&icon_names=search"
/>
    <title>Movies | Movies Ocean</title>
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
        <input type="search" id="searchInput" class="navbar-input" placeholder="Search..." autocomplete="off" />
          <div id="searchResults"></div>

      </form>
    </div>

    <div class="all-movies">
      <h4>All Movies</h4>
      <div class="posters-grid">
        <?php foreach ($movies as $movie): ?>
          <a href="<?php echo htmlspecialchars($movie['page']); ?>">
            <img src="<?php echo htmlspecialchars($movie['image']); ?>" alt="<?php echo htmlspecialchars($movie['title']); ?>" />
          </a>
        <?php endforeach; ?>
      </div>
    </div>

    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
    <script src="chatbot.js"></script>
  </body>
</html>