document.addEventListener("DOMContentLoaded", () => {
    const openBtn = document.getElementById("openBtn");
    const closeBtn = document.getElementById("banner-close");
    const overlay = document.getElementById("banner-div");

    // PRÜFUNG: Ist ein Fehler-Element im Overlay vorhanden?
    // Wir suchen nach der Klasse 'is-invalid' oder einem p-tag im Overlay
    const hasError = overlay ? (overlay.querySelector('.is-invalid') || overlay.querySelector('p')) : null;

    if (overlay) {
        if (hasError) {
            overlay.style.setProperty('display', 'flex', 'important');
        } else {
            overlay.style.display = "none";
        }
    }

    if (openBtn && overlay) {
        openBtn.addEventListener("click", (e) => {
            e.preventDefault();
            overlay.style.display = "flex";
        });
    }

    if (closeBtn && overlay) {
        closeBtn.addEventListener("click", (e) => {
            e.preventDefault();
            overlay.style.display = "none";
        });
    }
});
