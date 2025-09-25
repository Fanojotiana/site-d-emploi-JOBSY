//  Sélectionne les éléments d'entrée du mot de passe et de confirmation de mot de passe
const togglePassword = document.querySelector("#togglePassword");
const password = document.querySelector("#password");

const toggleConfirmPassword = document.querySelector("#toggleConfirmPassword");
const confirmPassword = document.querySelector("#confirm_password");

// Ajoute un événement sur le clic du bouton pour basculer l'affichage du mot de passe
togglePassword.addEventListener("click", function () {
  // Vérifie si le type du champ est "password" ou "text" et change-le
  const type = password.type === "password" ? "text" : "password";
  password.type = type;

  // Change l'icône du bouton en fonction du type
  type === "text"
    ? (this.innerHTML = `<i class="fa fa-eye-slash"></i>`)
    : (this.innerHTML = `<i class="fa fa-eye"></i>`);

  console.log(this);
});

// Ajoute un événement sur le clic du bouton pour basculer l'affichage du mot de passe de confirmation
toggleConfirmPassword.addEventListener("click", function () {
  // Vérifie si le type du champ est "password" ou "text" et change-le
  const type = confirmPassword.type === "password" ? "text" : "password";
  confirmPassword.type = type;

  // Change l'icône du bouton en fonction du type
  this.textContent = type === "password" ? "???" : "??";
});
