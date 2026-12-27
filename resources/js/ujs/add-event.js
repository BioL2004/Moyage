document.addEventListener("DOMContentLoaded", () => {

    // ============================================================
    // ELEMENTE
    // ============================================================
    const openBtn     = document.getElementById("add-button");
    const closeBtn    = document.getElementById("close-btn");
    const overlay     = document.getElementById("add-event");
    const typesDiv    = document.getElementById("event-modes");
    const types       = document.querySelectorAll(".add-event-type");
    const modeDetails = document.getElementById("mode-details");
    const themeDis    = document.getElementById("theme-dis");
    const discOv      = document.getElementById("discriptions");
    const typeInput   = document.getElementById("input-type");
    const backBtn     = document.getElementById("back-btn");
    const nextButtons = document.querySelectorAll(".next");
    const specsCheckboxes = document.querySelectorAll('#specs input[type="checkbox"]');
    const hiddenTypes      = document.getElementById('hidden-types');

    //event-pic
    const eventPicInput = document.getElementById("event-pic-input");
    const eventPic      = document.getElementById("event-pic");

    //Stepp
    let currentMode = null;
    let currentStep = null;

    // ============================================================
    // SCHRITT WECHSELN (zentrale Funktion)
    // ============================================================
    function goTo(from, to, displayType = "flex") {
        gsap.to(from, {
            autoAlpha: 0,
            scale: 0.3,
            duration: 0.5,
            ease: "power1.in",
            onComplete: () => {
                from.style.display = "none";

                gsap.set(to, { display: displayType });
                gsap.fromTo(to,
                    { autoAlpha: 0, scale: 0.3 },
                    { autoAlpha: 1, scale: 1, duration: 0.5, force3D: true }
                );
            }
        });
    }

    // ============================================================
    // GEOCODING: Adresse → Koordinaten + Bundesland + Landkreis
    // ============================================================
    async function geocodeAddress(street, nr, city, plz) {
        const query = `${street} ${nr}, ${plz} ${city}, Deutschland`.trim();

        try {
            const response = await fetch(
                `https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(query)}&format=jsonv2&addressdetails=1&limit=1`,
                { headers: { 'Accept-Language': 'de' } }
            );
            const results = await response.json();

            if (!results.length) {
                console.warn('Nominatim: Keine Koordinaten gefunden für', query);
                return null;
            }

            const result = results[0];

            return {
                lat: parseFloat(result.lat),
                lng: parseFloat(result.lon),
                bundesland: result.address?.state ?? null,
                landkreis: result.address?.county ?? result.address?.city ?? null
            };
        } catch (error) {
            console.error('Nominatim-Fehler:', error);
            return null;
        }
    }

    // ============================================================
    // FORMULAR ÖFFNEN
    // ============================================================
    if (openBtn && overlay) {
        openBtn.addEventListener("click", (e) => {
            e.preventDefault();
            gsap.set(overlay, { display: "flex", autoAlpha: 1, scale: 1 });

            let tl1 = gsap.timeline();
            tl1.to(openBtn, {
                duration: 1,
                scale: 0,
                ease: "power1.out",
                autoAlpha: 0,
                force3D: true,
                onComplete: () => openBtn.style.display = "none"
            });
            tl1.from(overlay, {
                autoAlpha: 0,
                scale: 0.3,
                duration: 1.5,
                force3D: true,
                stagger: { amount: 2, from: "center", ease: "power1.out" }
            }, "<");

            currentStep = "modes";
        });
    }

    // ============================================================
    // FORMULAR SCHLIEßEN
    // ============================================================
    if (closeBtn && overlay) {
        closeBtn.addEventListener("click", (e) => {
            e.preventDefault();

            let tl2 = gsap.timeline();
            tl2.to(overlay, {
                autoAlpha: 0,
                duration: 0.4,
                onComplete: () => {
                    overlay.style.display = "none";
                    resetForm();
                }
            });
            tl2.fromTo(openBtn,
                { display: "flex", autoAlpha: 0, scale: 0.5 },
                { autoAlpha: 1, scale: 1, duration: 0.4, force3D: true },
                "<"
            );
        });
    }

    // ============================================================
    // MODUS WÄHLEN (modes → details)
    // ============================================================
    if (typesDiv && modeDetails) {
        types.forEach(type => {
            type.addEventListener("click", () => {
                types.forEach(t => t.classList.remove("is-active"));
                type.classList.add("is-active");
                currentMode = parseInt(type.id.split("-")[0]);

                updateTypeInput(currentMode);

                goTo(typesDiv, modeDetails, "flex");
                if (backBtn) backBtn.style.display = "block";
                currentStep = "details";
            });
        });
    }

    // ============================================================
    // NEXT BUTTON
    // ============================================================
    nextButtons.forEach(btn => {
        btn.addEventListener("click", async () => {

            // details → theme/description (mit Geocoding)
            if (currentStep === "details") {
                if (!validateStep(modeDetails)) {
                    return;
                }

                // Adressfelder auslesen
                const street = document.querySelector('input[name="street"]')?.value ?? '';
                const nr     = document.querySelector('input[name="nr"]')?.value ?? '';
                const city   = document.querySelector('input[name="city"]')?.value ?? '';
                const plz    = document.querySelector('input[name="plz"]')?.value ?? '';

                if (city || street) {
                    btn.style.pointerEvents = 'none';
                    const geoData = await geocodeAddress(street, nr, city, plz);
                    btn.style.pointerEvents = 'auto';

                    if (geoData) {
                        const latInput        = document.getElementById('hidden-lat');
                        const lngInput        = document.getElementById('hidden-lng');
                        const bundeslandInput = document.getElementById('hidden-bundesland');
                        const landkreisInput  = document.getElementById('hidden-landkreis');

                        if (latInput)        latInput.value        = geoData.lat;
                        if (lngInput)        lngInput.value         = geoData.lng;
                        if (bundeslandInput) bundeslandInput.value  = geoData.bundesland;
                        if (landkreisInput)  landkreisInput.value   = geoData.landkreis;
                    }
                }

                if (currentMode === 1 || currentMode === 2) {
                    goTo(modeDetails, themeDis, "flex");
                    currentStep = "theme";
                } else {
                    // Privat (0) → theme-dis wird übersprungen, also min-s HIER setzen
                    const minInput = document.getElementById('min-size');
                    let minSize = parseInt(minInput?.value);

                    if (isNaN(minSize) || minSize < 1) {
                        minSize = 1;
                        if (minInput) minInput.value = 1;
                    }

                    goTo(modeDetails, discOv, "grid");
                    currentStep = "description";
                }
                return;
            }

            // theme → description (nur für Treffen/Veranstaltung, Modus 1/2)
            if (currentStep === "theme") {
                if (currentMode === 1) { // Treffen
                    const minInput = document.getElementById('min-size');
                    const maxInput = document.getElementById('max-size');

                    let minSize = parseInt(minInput?.value);
                    let maxSize = parseInt(maxInput?.value);

                    if (isNaN(minSize) || minSize < 1) {
                        minSize = 1;
                        if (minInput) minInput.value = 1;
                    }

                    if (isNaN(maxSize)) {
                        maxSize = 30;
                        if (maxInput) maxInput.value = 30;
                    }

                    if (maxSize > 30) {
                        alert('Bei Treffen sind maximal 30 Teilnehmer erlaubt.');
                        return;
                    }
                }

                if (currentMode === 2) { // Veranstaltung
                    const minInput = document.getElementById('min-size');
                    let minSize = parseInt(minInput?.value);

                    if (isNaN(minSize) || minSize < 1) {
                        minSize = 1;
                        if (minInput) minInput.value = 1;
                    }
                }

                updateHiddenTypes();

                goTo(themeDis, discOv, "grid");
                currentStep = "description";
            }
        });
    });
    // ============================================================
    // ZURÜCK BUTTON
    // ============================================================
    if (backBtn) {
        backBtn.addEventListener("click", () => {

            // description → theme (nur bei Treffen/Veranstaltung)
            if (currentStep === "description" && (currentMode === 1 || currentMode === 2)) {
                goTo(discOv, themeDis, "flex");
                currentStep = "theme";
                return;
            }

            // description → details (bei Privat)
            if (currentStep === "description" && currentMode === 0) {
                goTo(discOv, modeDetails, "flex");
                currentStep = "details";
                return;
            }

            // theme → details
            if (currentStep === "theme") {
                goTo(themeDis, modeDetails, "flex");
                currentStep = "details";
                return;
            }

            // details → modes
            if (currentStep === "details") {
                goTo(modeDetails, typesDiv, "flex");
                types.forEach(t => t.classList.remove("is-active"));
                if (themeDis)  themeDis.style.display = "none";
                if (typeInput) typeInput.value = "";
                currentMode = null;
                currentStep = "modes";
                backBtn.style.display = "none";
            }
        });
    }

    // ============================================================
    // Event-Pic
    // ============================================================
    if (eventPic && eventPicInput) {
        eventPicInput.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = (e) => {
                eventPic.src = e.target.result;
            };
            reader.readAsDataURL(file);
        });
    }

    // ============================================================
    // HIDDEN INPUT SETZEN
    // ============================================================
    function updateTypeInput(mode) {
        if (!typeInput) return;
        if (mode === 0) typeInput.value = "private";
        if (mode === 1) typeInput.value = "activity";
        if (mode === 2) typeInput.value = "event";
    }

    // ============================================================
    // EVENT-TYPES CHECKBOXEN → hidden-types sammeln
    // ============================================================
    function updateHiddenTypes() {
        const checked = [];
        specsCheckboxes.forEach(cb => {
            if (cb.checked) {
                // Text aus dem zugehörigen <p> holen
                const label = cb.closest('label')?.querySelector('p')?.textContent;
                if (label) checked.push(label);
            }
        });

        console.log('Checked types:', checked); // Debug
        console.log('specsCheckboxes count:', specsCheckboxes.length); // Debug

        if (hiddenTypes) hiddenTypes.value = JSON.stringify(checked);
    }

    specsCheckboxes.forEach(cb => {
        cb.addEventListener('change', updateHiddenTypes);
    });

    // ============================================================
    // Requireds Setzen
    // ============================================================
    function validateStep(container) {
        const inputs = container.querySelectorAll('input[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!input.value.trim()) {
                isValid = false;
                input.classList.add('is-invalid');
            } else {
                input.classList.remove('is-invalid');
            }
        });

        return isValid;
    }

    // ============================================================
    // RESET
    // ============================================================
    function resetForm() {
        currentMode = null;
        currentStep = null;
        types.forEach(t => t.classList.remove("is-active"));
        gsap.set(typesDiv,    { display: "flex", autoAlpha: 1, scale: 1 });
        gsap.set(modeDetails, { display: "none", autoAlpha: 0 });
        if (themeDis)  gsap.set(themeDis, { display: "none", autoAlpha: 0 });
        if (discOv)    gsap.set(discOv,   { display: "none", autoAlpha: 0 });
        if (backBtn)   backBtn.style.display  = "none";
        if (typeInput) typeInput.value        = "";
    }
});
