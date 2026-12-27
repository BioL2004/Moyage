// Globaler Speicher für die zu löschenden Dateien
window.selectedDeletes = {
    avatar: [],
    background: []
};

// Funktion für das Löschen global verfügbar machen
window.markForDeletion = function(type, fileName, fileId) {
    const wrapper = document.getElementById(fileId);
    if (!wrapper) return;

    const inputDelete = document.getElementById(`input-delete-${type}s`);
    const inputRestore = document.getElementById(`input-restore-${type}`);

    const index = window.selectedDeletes[type].indexOf(fileName);

    if (index === -1) {
        window.selectedDeletes[type].push(fileName);
        wrapper.classList.add('marked-for-delete');
        if (inputRestore && inputRestore.value === fileName) {
            inputRestore.value = '';
            wrapper.classList.remove('marked-for-restore');
        }
    } else {
        window.selectedDeletes[type].splice(index, 1);
        wrapper.classList.remove('marked-for-delete');
    }

    if (inputDelete) {
        inputDelete.value = JSON.stringify(window.selectedDeletes[type]);
    }
};

// Funktion für das Wiederherstellen global verfügbar machen
window.markForRestore = function(type, fileName, fileId) {
    const wrapper = document.getElementById(fileId);
    if (!wrapper) return;

    const inputRestore = document.getElementById(`input-restore-${type}`);
    const inputDelete = document.getElementById(`input-delete-${type}s`);

    document.querySelectorAll(`#${type}-archive .archive-item-wrapper`).forEach(el => {
        el.classList.remove('marked-for-restore');
    });

    const index = window.selectedDeletes[type].indexOf(fileName);
    if (index !== -1) {
        window.selectedDeletes[type].splice(index, 1);
        wrapper.classList.remove('marked-for-delete');
        if (inputDelete) {
            inputDelete.value = JSON.stringify(window.selectedDeletes[type]);
        }
    }

    wrapper.classList.add('marked-for-restore');
    if (inputRestore) {
        inputRestore.value = fileName;
    }
};
