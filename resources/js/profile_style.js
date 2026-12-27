import './ujs/profile.js';
import './ujs/icon-anm.js';
import './ujs/save_close.js';

const applyProfileTheme = () => {
    const config = window.MoyageConfig;
    if (!config) return;

    const root = document.documentElement;

    // 1. Hintergrund
    if (config.background) {
        root.style.setProperty('--dynamic-bg', `url("${config.background}")`);
    }

    // 2. Schriftart (Verbesserte Logik)
    if (config.fontName) {
        // Wir setzen den Namen so, wie er aus der DB kommt.
        // Falls er Leerzeichen hat (z.B. Open Sans), packen wir ihn in einfache Quotes.
        const fontStack = `'${config.fontName}', sans-serif`;
        root.style.setProperty('--selected-font', fontStack);
    }

    // 3. Darkmode
    if (config.darkmode) {
        document.body.classList.add('dark-theme');
    }
};

document.addEventListener('DOMContentLoaded', applyProfileTheme);
