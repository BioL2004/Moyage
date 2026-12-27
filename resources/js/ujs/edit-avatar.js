document.addEventListener('DOMContentLoaded', () => {
    window.avatarCropper = null;
    const avatarInput = document.getElementById('avatarUpload');
    const currentAvatar = document.getElementById('currentAvatar');
    const uploadButton = document.getElementById('saveAvatarContainer');

    if (!avatarInput || !currentAvatar) return;

    avatarInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        uploadButton.style.display = 'block';

        const reader = new FileReader();
        reader.onload = function(event) {
            if (window.avatarCropper) window.avatarCropper.destroy();

            currentAvatar.src = event.target.result;

            window.avatarCropper = new Cropper(currentAvatar, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 1,
                restore: false,
                guides: false,
                center: false,
                highlight: false,
                cropBoxMovable: false,
                cropBoxResizable: false,
                toggleDragModeOnDblclick: false,
            });
        };
        reader.readAsDataURL(file);
    });
});
