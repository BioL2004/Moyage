document.addEventListener('DOMContentLoaded', function() {
    const darkToggle = document.getElementById('darkModeToggle');
    const darkInput = document.getElementById('input-dark-mode');
    // Wir suchen zusätzlich den Slider-Span, falls der Klick dort landet
    const slider = document.querySelector('.slider');

    function updateDarkMode(is_checked) {
        darkInput.value = is_checked ? "1" : "0";
        // Optional: Hier könntest du direkt eine CSS-Klasse am Body togglen für Sofort-Vorschau
        // document.body.classList.toggle('dark-mode', is_checked);
    }

    if (darkToggle && darkInput) {
        // Init beim Laden
        updateDarkMode(darkToggle.checked);

        // Event bei Änderung des Inputs
        darkToggle.addEventListener('change', function() {
            updateDarkMode(this.checked);
        });

        // Falls die Checkbox komplett überdeckt ist, triggern wir beim Klick auf den Slider
        if (slider) {
            slider.addEventListener('click', function() {
                // Ein kleines Timeout, damit die Checkbox Zeit hat, ihren Status zu ändern
                setTimeout(() => {
                    updateDarkMode(darkToggle.checked);
                }, 50);
            });
        }
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const fontInput = document.getElementById('input-font-family');
    const selectedFontText = document.getElementById('selected-font');
    const optionsContainer = document.getElementById('font-options');

    if (optionsContainer && fontInput) {
        // Event Delegation: Wir hören auf Klicks im Container
        optionsContainer.addEventListener('click', function(e) {
            // Prüfe, ob das geklickte Element eine Option ist
            // (oder ein Kind-Element einer Option)
            const option = e.target.closest('.font-option') || e.target;

            // Hol den Font-Namen (entweder aus data-font oder Text)
            const fontValue = option.getAttribute('data-font') || option.innerText.trim();

            if (fontValue && fontValue !== "") {
                // 1. Wert in den Hidden-Input für Laravel schreiben
                fontInput.value = fontValue;

                // 2. Anzeige im UI aktualisieren
                if (selectedFontText) {
                    selectedFontText.innerText = fontValue;
                }
            }
        });
    }
});
