document.addEventListener('DOMContentLoaded', () => {
    const saveBtn = document.getElementById('saveAvatarContainer');
    const currentAvatar = document.getElementById('currentAvatar');
    const avatarInput = document.getElementById('avatarUpload');

    if (!saveBtn || !currentAvatar || !avatarInput) return;

    saveBtn.addEventListener('click', function() {
        if (!window.avatarCropper) {
            alert('Bitte zuerst ein Bild auswählen!');
            return;
        }

        // 1. Das Bild im Browser zuschneiden (Canvas)
        const canvas = window.avatarCropper.getCroppedCanvas({
            width: 400,
            height: 400,
            imageSmoothingQuality: 'high'
        });

        // 2. Umwandlung in Blob -> File -> Input (Der "Transport")
        canvas.toBlob((blob) => {
            // Wir erstellen eine neue Datei aus dem Blob
            const croppedFile = new File([blob], "avatar.webp", { type: "image/webp" });

            // DataTransfer nutzen, um das File-Input zu manipulieren
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(croppedFile);
            avatarInput.files = dataTransfer.files;

            // 3. Optische Vorschau: Base64 nur für das Auge im Browser setzen
            currentAvatar.src = canvas.toDataURL('image/webp');

            // 4. Cropper beenden
            window.avatarCropper.destroy();
            window.avatarCropper = null;

            saveBtn.style.display = "none";


            console.log("Bild wurde ins Input-Feld geschmuggelt. Bereit zum Speichern.");
        }, 'image/webp', 0.85);
    });
});
