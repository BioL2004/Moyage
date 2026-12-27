import './ujs/profile.js';
import './ujs/cs.js';
import './ujs/txt.js';
import './ujs/scene.js';
import './ujs/carousel.js';
import './ujs/font-change.js';

if (document.getElementById('scene-container')) {
    import('./ujs/scene-Anm.js');  // lazy loading
}

const applyProfileTheme = () => {
    const config = window.MoyageConfig;
    if (!config) return;

    const root = document.documentElement;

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
