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
<!DOCTYPE html>
<html lang="en">
  <head>
  <meta charset="UTF-8" />
  <title>Home | Movies Ocean</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css" />
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
<link rel="stylesheet" href="homes.css">
<link rel="stylesheet" href="chatbot.css">
<style>
  * { box-sizing: border-box; }
  html, body { margin: 0; padding: 0; height: 100%; background: #0d0d0d; }
  body { font-family: Arial, Helvetica, sans-serif; }

  .slider {
    position: relative;
    width: 100%;
    height: 100vh;
    overflow: hidden;
  }

  .slider-track {
    display: flex;
    height: 100%;
    transition: transform 0.7s ease-in-out;
  }

  .slide {
    min-width: 100%;
    height: 100%;
    position: relative;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
  }

  .slide-gradient {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.35) 55%, rgba(0,0,0,0.6) 100%);
  }

  .slide-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 3rem;
    padding: 0 6%;
    max-width: 1400px;
  }

  .poster img {
    width: 240px;
    border-radius: 10px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.6);
  }

  .info {
    display: flex;
    flex-direction: column;
    gap: 16px;
    max-width: 600px;
  }

  .info h1 {
    color: #fff;
    font-size: 2.4rem;
    margin: 0;
  }

  .info .logo {
    max-width: 320px;
    width: 100%;
    height: auto;
  }

  .tags { display: flex; gap: 14px; }
  .tags p {
    background: #fff;
    color: #000;
    padding: 4px 10px;
    border-radius: 4px;
    font-weight: bold;
    margin: 0;
  }

  .desc {
    color: #fff;
    font-size: 1rem;
    line-height: 1.5;
  }

  .buttons { display: flex; gap: 16px; margin-top: 6px; }

  .btn {
    font-size: 1rem;
    text-decoration: none;
    padding: 12px 22px;
    border-radius: 20px;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
    font-weight: bold;
  }

  .btn-accent { color: #fff; background: rgb(95, 9, 9); }
  .btn-accent:hover { background: rgb(66, 5, 5); }
  .btn-secondary { color: rgb(95, 9, 9); background: #fff; }
  .btn-secondary:hover { background: rgb(181, 190, 198); }

  .slider-arrow {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0,0,0,0.45);
    color: #fff;
    border: none;
    font-size: 1.6rem;
    padding: 14px 18px;
    cursor: pointer;
    border-radius: 10%;
    z-index: 3;
  }
  .slider-arrow:hover { background: rgb(95, 9, 9); }
  .prev { left: 20px; }
  .next { right: 20px; }

  .slider-dots {
    position: absolute;
    bottom: 30px;
    right: 40px;
    display: flex;
    gap: 8px;
    max-width: 70%;
    flex-wrap: wrap;
    z-index: 3;
  }
  .dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: rgba(255,255,255,0.4);
    cursor: pointer;
  }
  .dot.active { background: rgb(95, 9, 9); }
</style>
</head>
<body>
<div>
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

<div class="slider" id="slider">
  <div class="slider-track" id="sliderTrack">

    <div class="slide" style="background-image:url('batmanvssuperman.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="BATMAN VS SUPERMAN DAWN OF JUSTICE.webp" alt="BATMAN VS SUPERMAN DAWN OF JUSTICE" /></div>
        <div class="info">
          <h1>Batman v Superman: Dawn of Justice</h1>
          <div class="tags"><p>PG-13</p><p>2h 31m</p><p>2016</p></div>
          <p class="desc">Batman and Superman collide for the first time on the big screen, as Gotham's vigilante grows wary of Metropolis's godlike hero. As their rivalry escalates into open conflict, a far greater threat emerges — one that could put all of mankind at risk.</p>
          <div class="buttons">
            <a href="batman.php" class="btn btn-secondary">Visit page</a>
          </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('chain.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="chainsawman.webp" alt="CHAINSAW MAN" /></div>
        <div class="info">
          <img src="chainsawmanlogo.png" alt="CHAINSAW MAN" class="logo" />
          <div class="tags"><p>R</p><p>1h 40m</p><p>2025</p></div>
          <p class="desc">Based on the hugely popular anime series, Chainsaw Man continues in an all-new epic, action-fueled adventure. Amid a brutal war between devils and hunters, another battle starts in Denji's heart when he meets a mysterious girl named Reze. Facing secret enemies and fighting for his humanity, Denji revs up for his deadliest battle yet.</p>
          <div class="buttons">
            <a href="chainsawman.php" class="btn btn-secondary">Visit page</a>
    
          </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('conan the barbarian.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="conanthebarbarian.webp" alt="CONAN" /></div>
        <div class="info">
          <img src="conanlogo.png" alt="CONAN" class="logo" />
          <div class="tags"><p>R</p><p>1h 53m</p><p>2011</p></div>
          <p class="desc">In a colossal action-adventure film, the legendary Cimmerian warrior Conan embarks on a quest that turns from a personal vendetta into an epic battle against monsters, rivals, and a supernatural evil threatening all of Hyboria.</p>
          <div class="buttons">
            <a href="conan.php" class="btn btn-secondary">Visit page</a>

          </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('cobop.png')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="cowboybebop.webp" alt="COWBOY BEBOP" /></div>
        <div class="info">
          <h1>Cowboy Bebop: The Movie</h1>
          <div class="tags"><p>R</p><p>1h 55m</p><p>2003</p></div>
          <p class="desc">Set on Mars days before Halloween 2071, Cowboy Bebop: The Movie follows Spike Spiegel and the crew of the Bebop as they hunt down a terrorist who unleashed a lethal virus on Highway One. Driven by a massive bounty and the threat of a larger biochemical attack, the crew faces their deadliest adversary yet in a high-stakes race to save the planet.</p>
          <div class="buttons">
            <a href="cowboybebop.php" class="btn btn-secondary">Visit page</a>

          </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('john wick.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="johnwick.webp" alt="JOHN WICK" /></div>
        <div class="info">
          <img src="johnwicklogo.png" alt="JOHN WICK" class="logo" />
          <div class="tags"><p>R</p><p>2h 49m</p><p>2023</p></div>
          <p class="desc">John Wick (Keanu Reeves) uncovers a path to defeating The High Table. But before he can earn his freedom, Wick must face off against a new enemy with powerful alliances across the globe and forces that turn old friends into foes.</p>
          <div class="buttons">
            <a href="johnwick.php" class="btn btn-secondary">Visit page</a>

          </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('jjk5.png')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="jujutsu kaisen.webp" alt="JJK" /></div>
        <div class="info">
          <h1>Jujutsu Kaisen 0</h1>
          <div class="tags"><p>PG-13</p><p>1h 45m</p><p>2021</p></div>
          <p class="desc">Yuta Okkotsu is a nervous high school student who is suffering from a serious problem—his childhood friend Rika has turned into a curse and won't leave him alone. Since Rika is no ordinary curse, his plight is noticed by Satoru Gojo, a teacher at Jujutsu High, a school where fledgling exorcists learn how to combat curses. Gojo convinces Yuta to enroll, but can he learn enough in time to confront the curse that haunts him?</p>
          <div class="buttons">
                        <a href="jujutsukaisen.php" class="btn btn-secondary">Visit page</a>

          </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('kny.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="kimetsu.webp" alt="DEMON SLAYER" /></div>
        <div class="info">
          <h1>Demon Slayer: Kimetsu No Yaiba Infinity Castle</h1>
          <div class="tags"><p>PG-13</p><p>2h 35m</p><p>2025</p></div>
          <p class="desc">Part 1 of the film trilogy follows Tanjiro Kamado and the Demon Slayer Corps as they are plunged into the Infinity Castle by Muzan Kibutsuji. Following the Hashira Training, the ultimate war between the Demon Slayers and the demons officially begins inside the enemy's stronghold.</p>
          <div class="buttons">
                      <a href="KNY.php" class="btn btn-secondary">Visit page</a>
    
        </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('michael.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="michaeljackson.webp" alt="MICHAEL" /></div>
        <div class="info">
          <img src="michaellogo.png" alt="MICHAEL" class="logo" />
          <div class="tags"><p>PG-13</p><p>2h 7m</p><p>2026</p></div>
          <p class="desc">Michael is a biographical film from Lionsgate, Universal Pictures, and GK Films that explores the life and legacy of Michael Jackson. It follows his journey from his childhood debut in the Jackson Five to his rise as a global solo superstar, giving audiences an intimate look at both his iconic performances and his life off-stage.</p>
          <div class="buttons">
                      <a href="michael.php" class="btn btn-secondary">Visit page</a>
    
        </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('mortal kombat.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="mortalkombat.webp" alt="MORTAL KOMBAT II" /></div>
        <div class="info">
          <img src="mortalkombatlogo.png" alt="MORTAL KOMBAT II" class="logo" />
          <div class="tags"><p>R</p><p>1h 56m</p><p>2026</p></div>
          <p class="desc">New Line Cinema presents the highly anticipated new installment in the classic video game franchise, MORTAL KOMBAT II. This time, the fan-favorite champions—now backed by Johnny Cage himself—face off in a final, lawless tournament to overthrow the reign of Shao Kahn, a tyrant who threatens the very existence of Earthrealm and his followers.</p>
          <div class="buttons">
                    <a href="mortalkombat.php" class="btn btn-secondary">Visit page</a>
   
        </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('ninja.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="ninjaassassin.webp" alt="NINJA ASSASSIN" /></div>
        <div class="info">
          <h1>Ninja Assassin</h1>
          <div class="tags"><p>R</p><p>1h 39m</p><p>2009</p></div>
          <p class="desc">From the producers of The Matrix trilogy and the director of V for Vendetta, Ninja Assassin follows Raizo (Rain), a deadly killer who turns on the secret Ozunu Clan to avenge his friend's execution. Meanwhile in Berlin, Europol agent Mika Coretti (Naomie Harris) uncovers a trail connecting political assassinations to the same shadow network, joining forces with Raizo as he prepares his revenge.</p>
          <div class="buttons">
                      <a href="ninja.php" class="btn btn-secondary">Visit page</a>
    
        </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('sherlock holmes.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="sherlockholmes.webp" alt="SHERLOCK HOLMES" /></div>
        <div class="info">
          <img src="sherlocklogo.png" alt="SHERLOCK HOLMES" class="logo" />
          <div class="tags"><p>PG-13</p><p>2h 8m</p><p>2009</p></div>
          <p class="desc">Directed by Guy Ritchie, Sherlock Holmes stars Robert Downey Jr. as the master detective and Jude Law as Dr. Watson. Using sharp observation, brilliant deduction, and bare-knuckle fighting, Holmes and Watson tackle a deadly new threat to London that tests their skills like never before.</p>
          <div class="buttons">
                      <a href="sherlock.php" class="btn btn-secondary">Visit page</a>
    
        </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('spider-man-brand-3840x2160-26882.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="SPIDER-MAN BRAND NEW DAY.webp" alt="SPIDERMAN BRAND NEW DAY" /></div>
        <div class="info">
          <h1>Spider-Man Brand New Day</h1>
          <div class="tags"><p>PG-13</p><p>2h 25m</p><p>2026</p></div>
          <p class="desc">Four years after erasing everyone's memories of his existence in No Way Home, an isolated Peter Parker has dedicated himself entirely to being a full-time Spider-Man. However, as the intense pressures of non-stop crime-fighting trigger a dangerous physical evolution, Peter must confront a rising, formidable new threat tied to a strange pattern of crimes across New York City.</p>
          <div class="buttons">
                      <a href="spiderman.php" class="btn btn-secondary">Visit page</a>
    
        </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('star wars.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="starwars.webp" alt="STAR WARS" /></div>
        <div class="info">
          <img src="starwarslogo.png" alt="STAR WARS" class="logo" />
          <div class="tags"><p>PG-13</p><p>2h 12m</p><p>2026</p></div>
          <p class="desc">Set after the fall of the Empire, Star Wars: The Mandalorian and Grogu follows legendary bounty hunter Din Djarin and his apprentice Grogu as they assist the New Republic in securing the galaxy against scattered Imperial warlords. Directed by Jon Favreau, the film stars Pedro Pascal and Sigourney Weaver, with voice performances by Martin Scorsese and Jeremy Allen White.</p>
          <div class="buttons">
                      <a href="starwars.php" class="btn btn-secondary">Visit page</a>
  
        </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('the furious.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="thefourious.webp" alt="THE FURIOUS" /></div>
        <div class="info">
          <img src="thefuriouslogo.png" alt="THE FURIOUS" class="logo" />
          <div class="tags"><p>R</p><p>1h 53m</p><p>2026</p></div>
          <p class="desc">After the daughter of Wang Wei (Xie Miao) is kidnapped by a criminal network and he receives no help from the corrupt police, Wei sets out on a rampage to find her himself. His only ally is Navin (Joe Taslim) - a relentless journalist whose wife has mysteriously disappeared. Fueled by a furious vengeance, the unlikely duo ruthlessly fights against the kidnappers in this explosive martial arts showdown.</p>
          <div class="buttons">
                      <a href="thefurious.php" class="btn btn-secondary">Visit page</a>
    
        </div>
        </div>
      </div>
    </div>

    <div class="slide" style="background-image:url('psycho pass.jpg')">
      <div class="slide-gradient"></div>
      <div class="slide-content">
        <div class="poster"><img src="psychopass.webp" alt="PSYCHO-PASS PROVIDENCE" /></div>
        <div class="info">
          <h1>Psycho-Pass Providence</h1>
          <div class="tags"><p>PG-13</p><p>2h 25m</p><p>2023</p></div>
          <p class="desc">Set in January 2118, Psycho-Pass: Providence follows Chief Inspector
          Akane Tsunemori as she investigates the murder of Professor Stronskaya
          aboard a foreign vessel. Reunited with former fugitive Shinya Kogami,
          Akane must track down the "Stronskaya Papers"—a dangerous research
          document targeted by the paramilitary group Peacebreakers that
          threatens to dismantle Japan's government and the Sibyl System.</p>
          <div class="buttons">
                      <a href="psycho-pass.php" class="btn btn-secondary">Visit page</a>
    
        </div>
        </div>
      </div>
    </div>

  </div>

  <button class="slider-arrow prev" id="prevBtn">&#10094;</button>
  <button class="slider-arrow next" id="nextBtn">&#10095;</button>

  <div class="slider-dots" id="sliderDots"></div>
</div>
</div>
<script>
  const track   = document.getElementById('sliderTrack');
  const slides  = document.querySelectorAll('.slide');
  const dotsBox = document.getElementById('sliderDots');
  const prevBtn = document.getElementById('prevBtn');
  const nextBtn = document.getElementById('nextBtn');

  let index = 0;
  const slideCount = slides.length;
  const intervalTime = 6000; // how often it auto-slides (ms)
  let autoSlide;

  slides.forEach((_, i) => {
    const dot = document.createElement('div');
    dot.classList.add('dot');
    if (i === 0) dot.classList.add('active');
    dot.addEventListener('click', () => goToSlide(i));
    dotsBox.appendChild(dot);
  });
  const dots = document.querySelectorAll('.dot');

  function updateSlide() {
    track.style.transform = `translateX(-${index * 100}%)`;
    dots.forEach(d => d.classList.remove('active'));
    dots[index].classList.add('active');
  }

  function goToSlide(i) {
    index = i;
    updateSlide();
    resetAutoSlide();
  }

  function nextSlide() {
    index = (index + 1) % slideCount;
    updateSlide();
  }

  function prevSlide() {
    index = (index - 1 + slideCount) % slideCount;
    updateSlide();
  }

  function startAutoSlide() {
    autoSlide = setInterval(nextSlide, intervalTime);
  }

  function resetAutoSlide() {
    clearInterval(autoSlide);
    startAutoSlide();
  }

  nextBtn.addEventListener('click', () => { nextSlide(); resetAutoSlide(); });
  prevBtn.addEventListener('click', () => { prevSlide(); resetAutoSlide(); });

  const sliderEl = document.getElementById('slider');
  sliderEl.addEventListener('mouseenter', () => clearInterval(autoSlide));
  sliderEl.addEventListener('mouseleave', startAutoSlide);

  startAutoSlide();
</script>
    <script src="movies-database.js"></script>
    <script src="search-results.js"></script>
    <script src="chatbot.js"></script>
</body>
</html>
