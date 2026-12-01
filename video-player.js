const params = new URLSearchParams(window.location.search);
const movieId = params.get("movie");
const pageTitle = document.getElementById("pageTitle");
const backBtn = document.getElementById("backBtn");
const movieDiv = document.getElementById("player-wrapper");

movieDiv.innerHTML = `<iframe allow="autoplay; fullscreen" 
  allowfullscreen src="https://vidsrc.to/embed/movie/${movieId}"style="
    height: 100%;
    width: 100%;
"></iframe>`;
backBtn.addEventListener("click", () => {
  window.history.back();
});

// document.querySelector(".player-wrapper").innerHTML =
//   "<p style='color:white; text-align:center;'>Movie not found.</p>";
