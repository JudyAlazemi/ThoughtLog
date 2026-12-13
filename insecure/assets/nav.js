const menuButton = document.getElementById("menu");
const menuDropdown = document.getElementById("menu-dropdown");

menuButton.addEventListener("click", function () {
    menuDropdown.classList.toggle("open");
});

document.addEventListener("click", function (event) {
    if (!menuButton.contains(event.target) && !menuDropdown.contains(event.target)) {
        menuDropdown.classList.remove("open");
    }
});