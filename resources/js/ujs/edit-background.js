document.addEventListener('DOMContentLoaded', () => {
    let cropper;
    const bgInput = document.getElementById('backgroundUpload');
    const currentBg = document.getElementById('currentBackground');
    const saveBtn = document.getElementById('saveBackgroundBtn');
    const croppedInput = document.getElementById('cropped_background');
    const uploadButton = document.getElementById('saveBackgroundContainer');

    bgInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        uploadButton.style.display = 'block';

        const reader = new FileReader();
        reader.onload = function(event) {
            currentBg.src = event.target.result;

            if (cropper) cropper.destroy();
            cropper = new Cropper(currentBg, {
                aspectRatio: 16 / 9,
                viewMode: 1,
                dragMode: 'move',
                guides: false,
                center: false,
                highlight: false,
                cropBoxMovable: false,
                cropBoxResizable: false,
                ready() {
                    window.backgroundCropper.setData({
                        width: Math.round(window.backgroundCropper.getImageData().naturalWidth),
                        height: Math.round(window.backgroundCropper.getImageData().naturalHeight),
                    });
                }
            });
        };
        reader.readAsDataURL(file);
    });

    // Zoom per Mausrad
    currentBg.addEventListener('wheel', function(e) {
        if (!cropper) return;
        e.preventDefault();
        const zoomAmount = e.deltaY < 0 ? 0.05 : -0.05;
        cropper.zoom(zoomAmount);
    }, { passive: false });

    // "Background übernehmen" Button
    saveBtn.addEventListener('click', function() {
        if (!cropper) return;

        // Erzeugt das Canvas (1200px Breite ist ein guter Kompromiss)
        const canvas = cropper.getCroppedCanvas({
            width: 1200,
            height: 675,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });

        // In WebP umwandeln für bessere Performance
        const base64Data = canvas.toDataURL('image/webp', 0.8);

        // 1. In das Hidden-Field schreiben für den Server
        croppedInput.value = base64Data;

        // 2. Vorschau im UI fixieren
        currentBg.src = base64Data;

        // 3. Cropper zerstören
        cropper.destroy();
        cropper = null;

        // 4. File-Input leeren (spart Upload-Traffic)
        bgInput.value = "";

        alert('Hintergrund übernommen! Vergiss nicht, am Ende die Profil-Änderungen zu speichern.');
    });
});
