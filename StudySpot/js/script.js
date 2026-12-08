console.log("Welcome to StudySpot!");

const savedTheme = localStorage.getItem("studyspot-theme") || "light";

document.documentElement.setAttribute("data-theme", savedTheme);

function setupTheme() {
    const themeButton = document.getElementById("themeToggle");

    if (!themeButton) return;

    function updateButton() {
        const currentTheme = document.documentElement.getAttribute("data-theme");

        themeButton.textContent = currentTheme === "dark"
            ? "☀️ Light Mode"
            : "🌙 Dark Mode";
    }

    updateButton();

    themeButton.addEventListener("click", function () {
        const currentTheme = document.documentElement.getAttribute("data-theme");

        const newTheme = currentTheme === "dark" ? "light" : "dark";

        document.documentElement.setAttribute("data-theme", newTheme);

        localStorage.setItem("studyspot-theme", newTheme);

        updateButton();
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", setupTheme);
} else {
    setupTheme();
}
