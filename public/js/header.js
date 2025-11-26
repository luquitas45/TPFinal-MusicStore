document.addEventListener("DOMContentLoaded", () => {
  const accountBtn = document.querySelector(".account-btn");
  const dropdown = document.querySelector(".account-menu"); // Corregí la clase aquí para que coincida con CSS

  if (accountBtn && dropdown) {
    // Toggle al hacer clic en el botón
    accountBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      dropdown.classList.toggle("show");
    });

    // Cerrar si se hace clic fuera
    document.addEventListener("click", (e) => {
      if (!dropdown.contains(e.target) && !accountBtn.contains(e.target)) {
        dropdown.classList.remove("show");
      }
    });
  }
});
