// Mögliche Feldnamen für das Event-Bild (erstes vorhandenes gewinnt).
// Eigener Name pro Kalender: data-image-key="..." am .days-container
const IMAGE_KEYS = [
    'image', 'img', 'thumbnail', 'thumb', 'image_url', 'imageUrl', 'picture', 'pic',
    'event_pic', 'eventPic', 'photo', 'cover', 'poster', 'banner', 'bild'
];
const IMAGE_EXT = /\.(png|jpe?g|gif|webp|avif|svg)(\?.*)?$/i;

// Wert zu einer URL-Zeichenkette machen (String, Array oder Objekt mit url/src/path)
function pickUrl(value) {
    if (!value) return null;
    if (Array.isArray(value)) return pickUrl(value[0]);
    if (typeof value === 'object') return pickUrl(value.url || value.src || value.path || value.href);
    return typeof value === 'string' && value.trim() ? value.trim() : null;
}

function initCalendars() {
    const calendars = document.querySelectorAll('.universal-calendar-container');
    const startDateDisplay = document.getElementById('s-d');
    const endDateDisplay = document.getElementById('e-d');
    const dateDisplayContainer = document.getElementById('date');
    const calendarDiv = document.getElementById('calendar-div');
    const applyBtn = document.getElementById('calendar-apply');
    const today = new Date();

    function formatDate(date) {
        return date.toLocaleDateString('de-DE', {
            day: '2-digit',
            month: '2-digit',
            year: 'numeric'
        });
    }

    calendars.forEach(calendar => {
        let currentDate = new Date();
        let selectedStartDate = null;
        let selectedEndDate = null;

        const daysContainer = calendar.querySelector('.days-container');
        const calendarType = daysContainer?.dataset.type || 'events';
        const isEntries = calendarType === 'entries';
        const customImageKey = daysContainer?.dataset.imageKey || null;

        const monthTitle = calendar.querySelector('.month-title');
        const actualContainer = daysContainer || calendar.querySelector('.calendar-grid');
        const prevBtn = calendar.querySelector('.prev-btn');
        const nextBtn = calendar.querySelector('.next-btn');

        const entries = isEntries ? getEntriesForCalendar(calendar) : {};

        // Bild-URL eines Eintrags ermitteln:
        // 1. eigener Key (data-image-key), 2. bekannte Keys, 3. irgendein Feld, das wie ein Bild aussieht
        function getImageUrl(entry) {
            let raw = null;

            if (customImageKey) {
                raw = pickUrl(entry[customImageKey]);
            }
            if (!raw) {
                for (const key of IMAGE_KEYS) {
                    raw = pickUrl(entry[key]);
                    if (raw) break;
                }
            }
            if (!raw) {
                for (const value of Object.values(entry)) {
                    const candidate = pickUrl(value);
                    if (candidate && (candidate.startsWith('data:image/') || IMAGE_EXT.test(candidate))) {
                        raw = candidate;
                        break;
                    }
                }
            }

            if (!raw) return null;

            // Absolute URLs, Root-Pfade und data:-URLs unverändert lassen, sonst Basis-Pfad davor
            if (/^(https?:)?\/\//.test(raw) || raw.startsWith('/') || raw.startsWith('data:')) {
                return raw;
            }
            const base = window.MoyageConfig?.eventImageBase || '';
            return base + raw;
        }

        function createEntryElement(entry) {
            const entryEl = document.createElement('div');
            entryEl.classList.add('day-entry', 'day-entry--image');
            entryEl.title = entry.title || ''; // Name als Tooltip

            const showInitial = () => {
                entryEl.textContent = (entry.title || '?').charAt(0).toUpperCase();
            };

            const imageUrl = getImageUrl(entry);

            if (imageUrl) {
                const img = document.createElement('img');
                img.src = imageUrl;
                img.alt = entry.title || '';
                img.loading = 'lazy';
                img.addEventListener('error', () => {
                    img.remove();
                    showInitial();
                });
                entryEl.appendChild(img);
            } else {
                showInitial(); // Event ohne Bild: Anfangsbuchstabe im Kreis
            }

            if (entry.color) entryEl.style.backgroundColor = entry.color;
            return entryEl;
        }

        function render() {
            if (!actualContainer) return;

            const year = currentDate.getFullYear();
            const month = currentDate.getMonth();

            if (monthTitle) {
                monthTitle.innerText = currentDate.toLocaleString('de-DE', { month: 'long', year: 'numeric' });
            }

            const daysInMonth = new Date(year, month + 1, 0).getDate();
            const firstDayIndex = new Date(year, month, 1).getDay();
            const startColumn = firstDayIndex === 0 ? 7 : firstDayIndex;

            actualContainer.innerHTML = '';

            for (let day = 1; day <= daysInMonth; day++) {
                const dayElement = document.createElement('div');
                dayElement.classList.add('calendar-day');

                const thisDaysDate = new Date(year, month, day);
                const dateKey = `${year}-${String(month + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
                dayElement.dataset.date = dateKey;

                if (day === 1) {
                    dayElement.style.gridColumnStart = startColumn;
                }

                if (isEntries) {
                    dayElement.classList.add('calendar-day--entries');

                    // Tageszahl
                    const dayNumber = document.createElement('span');
                    dayNumber.classList.add('day-number');

                    if (
                        day === today.getDate() &&
                        month === today.getMonth() &&
                        year === today.getFullYear()
                    ) {
                        dayNumber.classList.add('day-number--today');
                    }

                    dayNumber.innerText = day;
                    dayElement.appendChild(dayNumber);

                    // Einträge darunter (als Bilder nebeneinander)
                    if (entries[dateKey]?.length) {
                        const wrap = document.createElement('div');
                        wrap.classList.add('day-entries');
                        entries[dateKey].forEach(entry => wrap.appendChild(createEntryElement(entry)));
                        dayElement.appendChild(wrap);
                    }
                } else {
                    dayElement.innerText = day;

                    if (selectedStartDate && thisDaysDate.getTime() === selectedStartDate.getTime()) {
                        dayElement.classList.add('selected-start');
                    }
                    if (selectedEndDate && thisDaysDate.getTime() === selectedEndDate.getTime()) {
                        dayElement.classList.add('selected-end');
                    }
                    if (selectedStartDate && selectedEndDate && thisDaysDate > selectedStartDate && thisDaysDate < selectedEndDate) {
                        dayElement.classList.add('in-range');
                    }

                    dayElement.addEventListener('click', () => {
                        if (!selectedStartDate || (selectedStartDate && selectedEndDate)) {
                            selectedStartDate = thisDaysDate;
                            selectedEndDate = null;
                        } else if (thisDaysDate < selectedStartDate) {
                            selectedStartDate = thisDaysDate;
                        } else {
                            selectedEndDate = thisDaysDate;
                        }
                        render();
                    });
                }

                actualContainer.appendChild(dayElement);
            }
        }

        prevBtn?.addEventListener('click', () => {
            currentDate.setDate(1); // verhindert Monatsüberspringen (z. B. 31. -> 1. des Übernächsten)
            currentDate.setMonth(currentDate.getMonth() - 1);
            render();
        });

        nextBtn?.addEventListener('click', () => {
            currentDate.setDate(1);
            currentDate.setMonth(currentDate.getMonth() + 1);
            render();
        });

        if (applyBtn && !isEntries) {
            applyBtn.addEventListener('click', () => {
                if (selectedStartDate && startDateDisplay) {
                    startDateDisplay.innerText = formatDate(selectedStartDate) + ' ';
                }
                if (selectedEndDate && endDateDisplay) {
                    endDateDisplay.innerText = ' - ' + formatDate(selectedEndDate);
                } else if (endDateDisplay) {
                    endDateDisplay.innerText = '';
                }
                if (dateDisplayContainer) dateDisplayContainer.style.display = 'flex';
                if (calendarDiv) calendarDiv.style.display = 'none';

                // Event an events.js senden, damit die Tabelle gefiltert werden kann
                document.dispatchEvent(new CustomEvent('dateRangeApplied', {
                    detail: {
                        start: selectedStartDate,
                        end: selectedEndDate
                    }
                }));
            });
        }

        render();
    });
}

function getEntriesForCalendar(calendar) {
    try {
        const daysContainer = calendar.querySelector('.days-container');
        return JSON.parse(daysContainer?.dataset.entries || '{}');
    } catch (error) {
        console.error('FEHLER BEIM PARSEN:', error);
        return {};
    }
}

// Läuft auch dann, wenn das Skript erst nach DOMContentLoaded geladen wird
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initCalendars);
} else {
    initCalendars();
}
