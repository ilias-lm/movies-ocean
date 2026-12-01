const searchInput = document.getElementById("searchInput");
const searchResults = document.getElementById("searchResults");

searchInput.addEventListener("input", function () {
  const query = this.value.toLowerCase().trim();
  searchResults.innerHTML = "";

  if (query === "") {
    searchResults.style.display = "none";
    return;
  }

  const matches = movies.filter((movie) =>
    movie.title.toLowerCase().includes(query),
  );

  if (matches.length === 0) {
    searchResults.innerHTML = "<p class='no-results'>No results found</p>";
  } else {
    matches.forEach((movie) => {
      const item = document.createElement("a");
      item.href = movie.page;
      item.classList.add("search-result-item");

      item.innerHTML = `
        <img src="${movie.poster}" alt="${movie.title}" class="search-result-poster" />
        <span>${movie.title}</span>
      `;

      searchResults.appendChild(item);
    });
  }

  searchResults.style.display = "block";
});

document.addEventListener("click", function (e) {
  if (
    !e.target.closest("#searchInput") &&
    !e.target.closest("#searchResults")
  ) {
    searchResults.style.display = "none";
  }
});

searchInput.addEventListener("keydown", function (e) {
  if (e.key === "Enter") {
    const firstMatch = searchResults.querySelector(".search-result-item");
    if (firstMatch) {
      window.location.href = firstMatch.href;
    }
  }
});
