import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener("DOMContentLoaded", () => {
    const track = document.getElementById("carouselTrack");
    if (!track) return;

    const totalSlides = track.children.length; // includes cloned slide
    let index = 0;

    setInterval(() => {
        index++;
        track.style.transition = "transform 0.8s cubic-bezier(0.65, 0, 0.35, 1)";
        track.style.transform = `translateX(-${index * 100}%)`;

        if (index === totalSlides - 1) {
            setTimeout(() => {
                track.style.transition = "none";
                index = 0;
                track.style.transform = "translateX(0)";
            }, 800);
        }
    }, 3000);
});
// Show / Hide Password
document.addEventListener("DOMContentLoaded", () => {
    const toggle = document.getElementById("togglePassword");
    const password = document.getElementById("passwordInput");

    if (!toggle || !password) return;

    toggle.addEventListener("click", () => {
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);

        toggle.textContent = type === "password" ? "👁" : "🙈";
    });
});