import './ujs/profile.js';
import './ujs/calendar.js';
import './ujs/add-event.js';
import './ujs/calendar-events.js';

const applyProfileTheme = () => {
    const config = window.MoyageConfig;
    if (!config) return;

    const root = document.documentElement;

    const bgUrl = config.bg || config.background;
    if (bgUrl) {
        root.style.setProperty('--dynamic-bg', `url("${bgUrl}")`);
    }

    if (config.fontName) {
        root.style.setProperty('--selected-font', `'${config.fontName}', sans-serif`);
    }

    if (config.darkmode) {
        document.body.classList.add('dark-theme');
    }
};

// Kalender weicht dem sichtbaren Sideboard aus
const watchSidebar = () => {
    const calendar = document.getElementById('calendar');
    const sideboard = document.querySelector('.sideboard');
    const toggle = document.querySelector('.profile'); // Ein-/Ausklapp-Button
    if (!calendar || !sideboard || !toggle) return;

    const drawer = document.getElementById('day-drawer');
    const drawerToggle = drawer?.querySelector('.day-drawer-toggle');

    const ABSTAND = 8; // Luft zwischen Kalender und Button in px
    let zuletzt = null;

    const pruefen = () => {
        const breite = document.documentElement.clientWidth;
        const offen = sideboard.getBoundingClientRect().width > 0;
        const mobil = window.innerWidth <= 640;

        // Am Handy legt sich das offene Profil über den Kalender
        const links = toggle.getBoundingClientRect().left;
        const margin = mobil && offen
            ? 0
            : Math.round(Math.max(breite * 0.025, breite - links + ABSTAND));
        // Platz für die linke Leiste
        const drawerOffen = drawer?.classList.contains('open');
        const rechtsVon = drawerToggle?.getBoundingClientRect().right ?? 0;
        const links2 = mobil && drawerOffen
            ? 0
            : Math.round(Math.max(breite * 0.025, rechtsVon + ABSTAND));

        const stand = `${margin}|${links2}|${breite}`;

        if (stand !== zuletzt) {
            zuletzt = stand;
            calendar.style.width = 'auto';
            calendar.style.marginLeft = `${links2}px`;
            calendar.style.marginRight = margin ? `${margin}px` : '';
        }

        requestAnimationFrame(pruefen);
    };

    pruefen();
};

document.addEventListener('DOMContentLoaded', () => {
    applyProfileTheme();
    watchSidebar();
});

// ── Events eines Tages anzeigen ────────────────────────────────
const el = (id) => document.getElementById(id);

function setDrawer(offen) {
    const drawer = el('day-drawer');
    if (!drawer) return;
    drawer.classList.toggle('open', offen);
    drawer.querySelector('.day-drawer-toggle').setAttribute('aria-expanded', offen);
}

function showEvent(ev) {
    const panel = el('event-discription');
    if (!panel) {
        console.warn('#event-discription fehlt im HTML');
        return;
    }

    const texts = {
        'dis-name': ev.title,
        'dis-saved': `${ev.saved ?? 0} Gespeichert`,
        'dis-views': `${ev.views ?? 0} Views`,
        'dis-event-loc': ev.location,
        'dis-event-price': ev.price,
        'dis-description': ev.description,
        'dis-event-link': ev.link,
        'dis-creator-link': ev.creator,
    };
    for (const [id, text] of Object.entries(texts)) {
        if (el(id)) el(id).textContent = text || '';
    }

    if (el('dis-image')) el('dis-image').src = ev.image || '';
    if (el('dis-event-link')) el('dis-event-link').href = /^https?:\/\//i.test(ev.link) ? ev.link : '#';
    if (el('dis-creator-link')) el('dis-creator-link').href = ev.creator_url || '#';

    for (const [id, values] of [['dis-themes', ev.themes], ['dis-hashtags', ev.hashtags]]) {
        el(id)?.replaceChildren(...(values || []).map((value) => {
            const li = document.createElement('li');
            li.textContent = value;
            return li;
        }));
    }

    panel.style.display = 'block';
}

function showDay(cell) {
    const root = cell.closest('.universal-calendar-container');
    const entries = JSON.parse(root.querySelector('.days-container').dataset.entries || '{}');
    const panel = document.querySelector('.calendar-day-panel'); // liegt neben dem Kalender
    if (!panel) {
        console.warn('.calendar-day-panel fehlt im HTML');
        return;
    }
    const list = panel.querySelector('.calendar-day-list');
    const date = cell.dataset.date;

    panel.querySelector('.calendar-day-title').textContent =
        new Date(date + 'T00:00').toLocaleDateString('de-DE', { dateStyle: 'full' });

    list.replaceChildren(...(entries[date] || []).map((ev) => {
        const button = document.createElement('button');
        button.type = 'button';
        button.textContent = ev.title;
        button.style.cssText = `display:block; border:0; border-left:4px solid ${ev.color || '#4a90e2'}`;
        button.addEventListener('click', () => showEvent(ev));
        return button;
    }));

    if (!list.children.length) list.textContent = 'Keine Events an diesem Tag.';
    panel.hidden = false;

    // Liste zeigen und Leiste ausfahren
    if (el('event-discription')) el('event-discription').style.display = 'none';
    setDrawer(true);
}

document.addEventListener('click', (e) => {
    const cell = e.target.closest('.universal-calendar-container--entries [data-date]');
    if (cell) showDay(cell);
    if (e.target.closest('.day-drawer-toggle')) {
        setDrawer(!el('day-drawer').classList.contains('open'));
    }
    if (e.target.closest('#event-dis-close') && el('event-discription')) {
        el('event-discription').style.display = 'none';
    }
});
