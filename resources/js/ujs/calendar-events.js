const el = (id) => document.getElementById(id);

function showEvent(ev) {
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
    for (const [id, text] of Object.entries(texts)) el(id).textContent = text || '';

    el('dis-image').src = ev.image || '';
    el('dis-event-link').href = /^https?:\/\//i.test(ev.link) ? ev.link : '#';
    el('dis-creator-link').href = ev.creator_url || '#';

    for (const [id, values] of [['dis-themes', ev.themes], ['dis-hashtags', ev.hashtags]]) {
        el(id).replaceChildren(...(values || []).map((value) => {
            const li = document.createElement('li');
            li.textContent = value;
            return li;
        }));
    }

    el('event-discription').style.display = 'block';
}

function showDay(cell) {
    const root = cell.closest('.universal-calendar-container');
    const entries = JSON.parse(root.querySelector('.days-container').dataset.entries || '{}');
    const panel = root.querySelector('.calendar-day-panel');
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
}

document.addEventListener('click', (e) => {
    const cell = e.target.closest('.universal-calendar-container--entries [data-date]');
    if (cell) showDay(cell);
    if (e.target.closest('#event-dis-close')) el('event-discription').style.display = 'none';
});
