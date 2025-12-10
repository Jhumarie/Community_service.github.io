
const burgerMenu = document.getElementById("burger-menu");
const navigationBar = document.getElementById("navigation-bar");
const closeBtn = document.getElementById("close-btn");

burgerMenu.addEventListener("click", () => navigationBar.classList.add("active"));
closeBtn.addEventListener("click", () => navigationBar.classList.remove("active"));