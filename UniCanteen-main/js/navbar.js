// Navbar scroll effect
document.addEventListener("DOMContentLoaded", function () {
    const nav = document.getElementById("mainNav");

    window.addEventListener("scroll", function () {
        if (window.scrollY > 50) {
            nav.classList.add("scrolled");
        } else {
            nav.classList.remove("scrolled");
        }
    });
});