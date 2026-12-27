const buttons = document.querySelectorAll('.header-dropdown');
let backup = null;
let imgBackup = null;

buttons.forEach(button => {
    button.addEventListener('click', function() {
        const buttonId = this.id;
        const targetId = buttonId.replace('header-', 'menu-');
        const menu = document.getElementById(targetId);

        // Hole das Bild-Element (entweder über ID oder direkt aus dem Button)
        const img = this.querySelector('img');

        if (img) {
            // 1. Altes Bild zurückdrehen, falls ein anderes offen war
            if (imgBackup !== null && imgBackup !== img) {
                gsap.to(imgBackup, { rotation: -90, duration: 0.25, ease: "power2.inOut" });
            }

            // 2. Aktuelles Bild animieren
            if (menu.style.display === "flex") {
                // Schließen: Zurück auf -90 Grad
                gsap.to(img, { rotation: -90, duration: 0.25, ease: "power2.inOut" });
                imgBackup = null;
            } else {
                // Öffnen: Auf 0 Grad (oder deine Zielrotation)
                gsap.to(img, { rotation: 0, duration: 0.25, ease: "power2.inOut" });
                imgBackup = img;
            }
        }

        if (!menu) return;

        // Menü-Logik (wie gehabt)
        if (backup !== null && backup !== menu) {
            backup.style.display = "none";
        }

        if (menu.style.display === "flex") {
            menu.style.display = "none";
            backup = null;
        } else {
            menu.style.display = "flex";
            backup = menu;
        }
    });
});
