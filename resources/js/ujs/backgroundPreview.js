const input = document.getElementById('backgroundUpload');
const preview = document.getElementById('backgroundPreview');
const editor = document.getElementById('backgroundEditor');
const uploadButton = document.getElementById('saveBackgroundContainer');

input.addEventListener('change', (e) => {
    const file = e.target.files[0];
    if (!file) return;

    // Nur Bilder erlauben (optional, aber sinnvoll)
    if (!file.type.startsWith('image/')) {
        alert('Bitte nur Bilddateien auswählen');
        return;
    }

    // Vorschau erzeugen
    const reader = new FileReader();

    reader.onload = function (event) {
        preview.src = event.target.result;
        editor.classList.remove('hidden'); // Editor anzeigen
    };

    uploadButton.style.display = "none";

    reader.readAsDataURL(file);
});

