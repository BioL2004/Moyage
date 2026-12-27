import './ujs/profile-loader-map.js';
import './ujs/edit-avatar.js';
import './ujs/profile.js';
import './ujs/dropdown.js';
import './ujs/avatarPreview.js';
import './ujs/edit-background.js';
import './ujs/backgroundPreview.js';
import './ujs/font-change.js';
import './ujs/save_close.js';
import './ujs/profile-media.js';
import './ujs/archive-handler.js';

const getMoyageSettings = () => {
    const name = "moyage_settings=";
    // decodeURIComponent ist wichtig, falls Laravel Sonderzeichen (wie Pfad-Slashes) maskiert
    const decodedCookie = decodeURIComponent(document.cookie);
    const ca = decodedCookie.split(';');

    for (let i = 0; i < ca.length; i++) {
        let c = ca[i].trim();
        if (c.indexOf(name) === 0) {
            try {
                return JSON.parse(c.substring(name.length, c.length));
            } catch (e) {
                console.error("Moyage Cookie JSON fehlerhaft", e);
                return null;
            }
        }
    }
    return null;
};

/**
 * Wendet das Design basierend auf einem Konfigurations-Objekt an
 */
const applyTheme = (config) => {
    if (!config) return;

    const root = document.documentElement;

    // 1. Hintergrund setzen (Unterstützt 'bg' vom Cookie und 'background' vom Blade-Objekt)
    const bgUrl = config.bg || config.background;
    if (bgUrl) {
        root.style.setProperty('--dynamic-bg', `url("${bgUrl}")`);
    }

    // 2. Schriftart setzen
    if (config.font) {
        root.style.setProperty('--selected-font', `"${config.font}", sans-serif`);
    }

    // 3. Darkmode (Prüft auf Boolean, Zahl 1 oder String "1")
    const isDark = config.darkmode === true || config.darkmode === 1 || config.darkmode === "1";

    if (isDark) {
        document.body.classList.add('dark-theme');
    } else {
        document.body.classList.remove('dark-theme');
    }
};

/**
 * Initialisierung beim Laden der Seite
 */
document.addEventListener('DOMContentLoaded', () => {
    // Priorität 1: Schau ins Cookie (enthält die Daten direkt nach dem Login)
    const cookieSettings = getMoyageSettings();

    if (cookieSettings) {
        applyTheme(cookieSettings);
    }
    // Priorität 2: Fallback auf das Inline-Objekt window.MoyageConfig aus dem Blade-Header
    else if (window.MoyageConfig) {
        applyTheme(window.MoyageConfig);
    }
});

export { applyTheme };

document.addEventListener('DOMContentLoaded', () => {
    const toggle   = document.getElementById('toggleSwitchBusiness');
    const hidden   = document.getElementById('input-business');

    if (!toggle || !hidden) return;

    toggle.addEventListener('change', () => {
        hidden.value = toggle.checked ? '1' : '0';
    });
});
