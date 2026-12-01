const avatarPerfil = document.querySelector(".profile-avatar");
const sairPratico = document.getElementById("sairPratico");
let logoutVisivel = false;

if (avatarPerfil && sairPratico) {
  function alternarLogout() {
    logoutVisivel = !logoutVisivel;
    sairPratico.style.display = logoutVisivel ? "flex" : "none";
  }

  avatarPerfil.addEventListener("pointerdown", alternarLogout);
  avatarPerfil.addEventListener("keydown", function (event) {
    if (event.key === "Enter" || event.key === " ") {
      alternarLogout();
    }
  });
}
