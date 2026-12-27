document.addEventListener('DOMContentLoaded', () => {

    const selected = document.getElementById("selected-font");
    const optionsContainer = document.getElementById("font-options");
    const dropdown = document.getElementById("font-dropdown");

    if (!selected || !optionsContainer) {
        console.warn("Font Dropdown nicht gefunden");
        return;
    }

    let fontsCache = [];

    // 🔹 Standard Option
    const defaultOption = document.createElement("div");
    defaultOption.classList.add("option");
    defaultOption.textContent = "Standard";

    defaultOption.addEventListener("click", () => {
        selected.textContent = "Standard";
        selected.style.fontFamily = "";

        document.body.style.fontFamily = "";

        localStorage.setItem("userFont", "default");

        optionsContainer.style.display = "none";
    });

    optionsContainer.appendChild(defaultOption);

    // 🔹 Fonts laden
    fetch('/json/general/fonts/fonts.json')
        .then(res => res.json())
        .then(fonts => {
            fontsCache = fonts;

            fonts.forEach(f => {

                // Font laden
                if (f.type === "google") {
                    const link = document.createElement("link");
                    link.rel = "stylesheet";
                    link.href = f.url;
                    document.head.appendChild(link);
                }

                const div = document.createElement("div");
                div.classList.add("option");
                div.textContent = f.name;

                // Vorschau
                div.style.fontFamily = `'${f.name}', sans-serif`;

                div.addEventListener("click", () => {
                    selected.textContent = f.name;
                    selected.style.fontFamily = `'${f.name}', sans-serif`;

                    document.body.style.fontFamily = `'${f.name}', sans-serif`;

                    localStorage.setItem("userFont", f.name);

                    optionsContainer.style.display = "none";
                });

                optionsContainer.appendChild(div);
            });

            // 🔹 gespeicherte Font laden
            const savedFont = localStorage.getItem("userFont");

            if (savedFont && savedFont !== "default") {
                selected.textContent = savedFont;
                selected.style.fontFamily = `'${savedFont}', sans-serif`;
                document.body.style.fontFamily = `'${savedFont}', sans-serif`;
            } else {
                selected.textContent = "Standard";
                selected.style.fontFamily = "";
            }
        });

    // 🔹 Dropdown öffnen/schließen
    selected.addEventListener("click", () => {
        optionsContainer.style.display =
            optionsContainer.style.display === "block" ? "none" : "block";
    });

    // 🔹 Klick außerhalb → schließen
    document.addEventListener("click", (e) => {
        if (dropdown && optionsContainer) {
            if (!dropdown.contains(e.target)) {
                optionsContainer.style.display = "none";
            }
        }
    });

});
