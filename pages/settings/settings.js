// Settings Color Customisation Script
document.addEventListener("DOMContentLoaded", function () {
    const accentPicker = document.getElementById("accent_picker");
    const navyPicker = document.getElementById("navy_picker");
    const presetCards = document.querySelectorAll(".preset-card");
    const settingsForm = document.getElementById("settingsForm");

    // Helper: update live variables
    function updateThemePreview(accent, navy) {
        document.documentElement.style.setProperty('--accent', accent);
        document.documentElement.style.setProperty('--navy', navy);
        
        // Also update standard selectors if nav-toggle or global elements use it directly
        const nav = document.getElementById("main-nav");
        if (nav) {
            nav.style.backgroundColor = navy;
        }
    }

    // Connect pickers
    if (accentPicker && navyPicker) {
        accentPicker.addEventListener("input", function () {
            // Remove active status on preset cards since it is custom now
            presetCards.forEach(c => c.classList.remove("active"));
            updateThemePreview(accentPicker.value, navyPicker.value);
        });

        navyPicker.addEventListener("input", function () {
            presetCards.forEach(c => c.classList.remove("active"));
            updateThemePreview(accentPicker.value, navyPicker.value);
        });
    }

    // Connect presets
    presetCards.forEach(card => {
        card.addEventListener("click", function () {
            presetCards.forEach(c => c.classList.remove("active"));
            this.classList.add("active");

            const accent = this.getAttribute("data-accent");
            const navy = this.getAttribute("data-navy");

            if (accentPicker && navyPicker) {
                accentPicker.value = accent;
                navyPicker.value = navy;
            }

            updateThemePreview(accent, navy);
        });
    });
});
