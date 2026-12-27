import './ujs/profile.js';
//import './ujs/icon-anm.js';
import './ujs/loader-map.js';
import './ujs/save_close.js';
import './ujs/calendar.js';
import { germanyBounds, loadMarkers, showLeafletMap, updateBackButton, enableMarkerRepositioning } from './ujs/loader-map.js';

let displayFilter = false;
let displayInfo = false;
let displaySearch = true;
let displayFil = true;
let displayCal = false;
let selectedDateRange = { start: null, end: null };


document.addEventListener("DOMContentLoaded", () => {
const search          = document.getElementById("search");
const filter          = document.getElementById("search-field");
    const search_field    = document.getElementById("search-Field");
    const search_input    = document.getElementById("search-event");
    const filter_field    = document.getElementById("filter-Field");
    const filter_input    = document.getElementById("table");
    const calendar_open   = document.getElementById("calendar-open");
    const calendar_field  = document.getElementById("calendar-div");
    const calendar_close  = document.getElementById("calendar-close");
    const discrip_field   = document.getElementById("event-discription");
    const remember        = document.getElementById("dis-save-remember");
    const copy            = document.getElementById("dis-share-btn");
    const radiusKmInput   = document.getElementById('radius-km');
    const radiusKmValue   = document.getElementById('radius-km-value');

    const params = new URLSearchParams(window.location.search);
    let panelMode = params.has('marker') ? 'detail' : 'filter';

    // ============================================================
    // SEARCH-TOGGLE (Filter-Panel ODER Detail-Panel)
    // ============================================================
    if (search && filter) {
        if (panelMode === 'detail') {
            search.classList.add('is-open');
            displayInfo = true;
        }

        search.addEventListener('click', () => {
            if (panelMode === 'detail') {
                displayInfo = !displayInfo;
                if (discrip_field) discrip_field.style.display = displayInfo ? 'block' : 'none';
                search.classList.toggle('is-open', displayInfo);
            } else {
                displayFilter = !displayFilter;
                filter.style.display = displayFilter ? 'block' : 'none';
                search.classList.toggle('is-open', displayFilter);
            }
        });
    }

    // ============================================================
    // Merken
    // ============================================================
    const rememberBtn = document.getElementById("dis-save-remember");
    let currentMarkerId = null;

    if (rememberBtn) {
        rememberBtn.addEventListener("click", async () => {
            if (!currentMarkerId) return;

            try {
                const response = await fetch(`/markers/${currentMarkerId}/save`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    }
                });

                const data = await response.json();

                if (data.success) {
                    const savedText = document.getElementById('dis-saved');
                    if (savedText) savedText.textContent = `${data.count} Gespeichert`;

                    rememberBtn.classList.toggle('is-saved', data.saved);

                    // Tabellenzeile ebenfalls aktualisieren
                    const row = document.querySelector(`#event-table tbody tr[data-id="${currentMarkerId}"]`);
                    if (row) {
                        row.dataset.isSaved = data.saved ? '1' : '0';
                        row.dataset.saveCount = data.count;
                    }
                }
            } catch (error) {
                console.error('Fehler beim Merken:', error);
            }
        });
    }

    // ============================================================
    // Teilen
    // ============================================================
    if (copy) {
        copy.addEventListener("click", (e) => {
            navigator.clipboard.writeText(window.location.href)
                .then(() => {
                    const toast = document.createElement("div");
                    toast.innerText = "Event kopiert";

                    Object.assign(toast.style, {
                        position: "fixed",
                        top: `${e.clientY - 40}px`,
                        left: `${e.clientX}px`,
                        transform: "translateX(-50%)",
                        backgroundColor: "#333",
                        color: "#fff",
                        padding: "6px 12px",
                        borderRadius: "4px",
                        boxShadow: "0 2px 5px rgba(0,0,0,0.2)",
                        zIndex: "9999",
                        fontSize: "13px",
                        fontFamily: "sans-serif",
                        pointerEvents: "none"
                    });

                    document.body.appendChild(toast);

                    setTimeout(() => {
                        toast.remove();
                    }, 2000);
                });
        });
    }

    // ============================================================
    // SUCHFELD AUF-/ZUKLAPPEN
    // ============================================================
    if (search_field && search_input) {
        search_field.addEventListener('click', () => {
            displaySearch = !displaySearch;
            search_input.style.display = displaySearch ? 'flex' : 'none';
            search_field.style.borderRadius = displaySearch ? '2.5rem 2.5rem 0 0' : '2.5rem';
            search_field.style.marginBottom = displaySearch ? '0' : '2rem';
            gsap.to('.search-anm', {
                rotate: displaySearch ? 0 : 180,
                duration: 0.4,
                overwrite: "auto",
            });
        });
    }

    // ============================================================
    // FILTERFELD AUF-/ZUKLAPPEN
    // ============================================================
    if (filter_field && filter_input) {
        filter_field.addEventListener('click', () => {
            displayFil = !displayFil;
            filter_input.style.display = displayFil ? 'flex' : 'none';
            filter_field.style.borderRadius = displayFil ? '2.5rem 2.5rem 0 0' : '2.5rem';
            filter_field.style.marginBottom = displayFil ? '0' : '2rem';
            gsap.to('.filter-anm', {
                rotate: displayFil ? 0 : 180,
                duration: 0.4,
                overwrite: "auto",
            });
        });
    }

    // ============================================================
    // KALENDER AUF-/ZUKLAPPEN
    // ============================================================
    if (calendar_field && calendar_close && calendar_open) {
        calendar_open.addEventListener('click', () => {
            displayCal = true;
            calendar_field.style.display = 'flex';
        });

        calendar_close.addEventListener('click', () => {
            displayCal = false;
            calendar_field.style.display = 'none';
        });
    }

    // ============================================================
    // ZENTRALE TABELLEN-FILTER (Suche + Themen + Preis + Besucher + Zeitraum + Umkreis)
    // ============================================================
    const eventSearchInput = document.querySelector('#search-event input');
    const filterCheckboxes = document.querySelectorAll('#table input[type="checkbox"][data-filter]');
    const tableRows        = document.querySelectorAll('#event-table tbody tr');
    const tableBody        = document.querySelector('#event-table tbody');

    const minFeeInput      = document.querySelector('input[name="min-price"]');
    const maxFeeInput      = document.querySelector('input[name="max-price"]');
    const minVisitorsInput = document.querySelector('input[name="min-visitors"]');
    const maxVisitorsInput = document.querySelector('input[name="max-visitors"]');

    // Haversine-Formel: Entfernung zwischen zwei Koordinaten in km
    function calculateDistanceKm(lat1, lng1, lat2, lng2) {
        const R = 6371; // Erdradius in km
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLng = (lng2 - lng1) * Math.PI / 180;
        const a =
            Math.sin(dLat / 2) * Math.sin(dLat / 2) +
            Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
            Math.sin(dLng / 2) * Math.sin(dLng / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        return R * c;
    }

    function applyAllFilters() {
        if (!tableRows.length) return;

        const query = eventSearchInput ? eventSearchInput.value.trim().toLowerCase() : '';

        const activeThemeFilters = filterCheckboxes.length
            ? Array.from(filterCheckboxes).filter(cb => cb.checked).map(cb => cb.dataset.filter)
            : [];

        const minFee      = minFeeInput      ? parseFloat(minFeeInput.value)      : NaN;
        const maxFee      = maxFeeInput      ? parseFloat(maxFeeInput.value)      : NaN;
        const minVisitors = minVisitorsInput ? parseInt(minVisitorsInput.value)   : NaN;
        const maxVisitors = maxVisitorsInput ? parseInt(maxVisitorsInput.value)   : NaN;
        const radiusKm    = radiusKmInput    ? parseFloat(radiusKmInput.value)    : NaN;

        tableRows.forEach(row => {
            const name = row.dataset.name || '';
            const city = row.dataset.city || '';

            let themes = [];
            try {
                themes = JSON.parse(row.dataset.themes || '[]');
            } catch (e) {
                themes = [];
            }
            const themesLower = themes.map(t => t.toLowerCase());

            const matchesSearch = !query
                || name.includes(query)
                || city.includes(query)
                || themesLower.some(theme => theme.includes(query));

            const matchesThemeFilter = activeThemeFilters.length === 0
                || activeThemeFilters.some(f => themes.includes(f));

            const rowMinPrice = parseFloat(row.dataset.minPrice) || 0;
            const rowMaxPrice = parseFloat(row.dataset.maxPrice) || Infinity;

            const matchesMinFee = isNaN(minFee) || rowMaxPrice >= minFee;
            const matchesMaxFee = isNaN(maxFee) || rowMinPrice <= maxFee;

            const rowMinVisitors = parseInt(row.dataset.minVisitors) || 0;
            const rowMaxVisitors = parseInt(row.dataset.maxVisitors) || Infinity;

            const matchesMinVisitors = isNaN(minVisitors) || rowMaxVisitors >= minVisitors;
            const matchesMaxVisitors = isNaN(maxVisitors) || rowMinVisitors <= maxVisitors;

            let matchesDateRange = true;
            if (selectedDateRange.start || selectedDateRange.end) {
                const rowFrom = new Date(row.dataset.from);
                const rowTo   = new Date(row.dataset.to);

                if (selectedDateRange.start && rowTo < selectedDateRange.start) {
                    matchesDateRange = false;
                }
                if (selectedDateRange.end && rowFrom > selectedDateRange.end) {
                    matchesDateRange = false;
                }
            }

            // Umkreissuche – nutzt den aktuell gesetzten Kartenmarker als Mittelpunkt
            let matchesRadius = true;
            if (!isNaN(radiusKm) && window._leafletMarker) {
                const center = window._leafletMarker.getLatLng();
                const rowLat = parseFloat(row.dataset.lat);
                const rowLng = parseFloat(row.dataset.lng);

                if (!isNaN(rowLat) && !isNaN(rowLng)) {
                    const distance = calculateDistanceKm(
                        center.lat, center.lng,
                        rowLat, rowLng
                    );
                    matchesRadius = distance <= radiusKm;
                } else {
                    matchesRadius = false;
                }
            }

            const matchesAll = matchesSearch
                && matchesThemeFilter
                && matchesMinFee
                && matchesMaxFee
                && matchesMinVisitors
                && matchesMaxVisitors
                && matchesDateRange
                && matchesRadius;

            row.style.display = matchesAll ? '' : 'none';
        });
    }

    // Live-Suche mit Debounce (250ms)
    let searchDebounce;
    if (eventSearchInput) {
        eventSearchInput.addEventListener('input', () => {
            clearTimeout(searchDebounce);
            searchDebounce = setTimeout(applyAllFilters, 250);
        });
    }

    filterCheckboxes.forEach(cb => {
        cb.addEventListener('change', applyAllFilters);
    });

    [minFeeInput, maxFeeInput, minVisitorsInput, maxVisitorsInput].forEach(input => {
        if (input) input.addEventListener('input', applyAllFilters);
    });

    document.addEventListener('dateRangeApplied', (e) => {
        selectedDateRange = e.detail;
        applyAllFilters();
    });

    // ============================================================
    // RADIUS-KREIS AUF DER KARTE ANZEIGEN
    // ============================================================
    let radiusCircle = null;

    function updateRadiusCircle() {
        if (!window._leafletMap || !window._leafletMarker) return;

        const radiusKm = radiusKmInput ? parseFloat(radiusKmInput.value) : NaN;

        if (radiusCircle) {
            window._leafletMap.removeLayer(radiusCircle);
            radiusCircle = null;
        }

        if (isNaN(radiusKm)) return;

        const center = window._leafletMarker.getLatLng();

        radiusCircle = L.circle(center, {
            radius: radiusKm * 1000, // Leaflet nutzt Meter
            color: '#001d75',
            fillColor: '#001d75',
            fillOpacity: 0.1,
            weight: 2
        }).addTo(window._leafletMap);
    }

    if (radiusKmInput) {
        radiusKmInput.addEventListener('input', () => {
            if (radiusKmValue) radiusKmValue.textContent = `${radiusKmInput.value} km`;
            applyAllFilters();
            updateRadiusCircle();
        });
    }

    // Wenn der Marker neu gesetzt wird (neue Stadtsuche etc.), Kreis + Filter aktualisieren
    document.addEventListener('markerMoved', () => {
        updateRadiusCircle();
        applyAllFilters();
    });

    applyAllFilters();

    // ============================================================
    // EVENT-DETAIL-MODAL
    // ============================================================
    const eventDetailModal = document.getElementById('event-discription');
    const disCloseBtn      = document.getElementById('event-dis-close');
    const fieldEvent       = document.getElementById('search-field');

    // ============================================================
    // TAGS IM MODAL KLICKBAR MACHEN → zurück zur Suche/Filter
    // ============================================================
    function searchForTag(tagText) {
        const cleanTag = tagText.trim();

        let foundCheckbox = null;
        filterCheckboxes.forEach(cb => {
            if (cb.dataset.filter?.toLowerCase() === cleanTag.toLowerCase()) {
                foundCheckbox = cb;
            }
        });

        if (eventDetailModal) eventDetailModal.style.display = 'none';
        if (fieldEvent) fieldEvent.style.display = 'block';
        panelMode = 'filter';

        const url = new URL(window.location);
        url.searchParams.delete('marker');
        window.history.pushState({}, '', url);

        if (foundCheckbox) {
            foundCheckbox.checked = true;
            applyAllFilters();

            displayFilter = true;
            if (filter) filter.style.display = 'block';
            if (search) search.classList.add('is-open');

        } else {
            if (eventSearchInput) {
                eventSearchInput.value = cleanTag;
                applyAllFilters();
            }
        }
    }

    document.addEventListener('click', (e) => {
        const li = e.target.closest('#dis-themes li, #dis-hashtags li');
        if (!li) return;
        const text = li.textContent.replace(/^#/, '');
        searchForTag(text);
    });

    // ============================================================
    // DETAILANSICHT ÖFFNEN
    // ============================================================
    function openEventDetail(row) {
        currentMarkerId = row.dataset.id;


        document.getElementById('dis-name').textContent = row.dataset.displayName;
        document.getElementById('dis-image').src = row.dataset.image;
        document.getElementById('dis-description').textContent = row.dataset.description || '';

        const svgContainer = document.getElementById('svg-germany');
        const tooltip       = document.getElementById('map-tooltip');
        updateBackButton(true, svgContainer, tooltip);

        // 1. Profil des Erstellers (Link + Name)
        const creatorLinkEl = document.getElementById('dis-creator-link');
        if (creatorLinkEl) {
            const creatorUrl  = row.dataset.creatorUrl;
            const creatorName = row.dataset.creatorName;
            if (creatorUrl && creatorName) {
                creatorLinkEl.href = creatorUrl;
                creatorLinkEl.textContent = creatorName;
                creatorLinkEl.style.display = 'inline';
            } else {
                creatorLinkEl.textContent = creatorName || 'Unbekannt';
                creatorLinkEl.removeAttribute('href');
            }
        }

        // 2. Link zum eigentlichen Event
        const eventLinkEl = document.getElementById('dis-event-link');
        if (eventLinkEl) {
            const eventUrl = row.dataset.eventUrl;
            const isSafeUrl = eventUrl && /^https?:\/\//i.test(eventUrl);

            if (isSafeUrl) {
                eventLinkEl.href = eventUrl;
                eventLinkEl.textContent = eventUrl.replace(/^https?:\/\//, '');
                eventLinkEl.target = '_blank';
                eventLinkEl.rel = 'noopener noreferrer';
                eventLinkEl.style.display = 'inline';
            } else {
                eventLinkEl.removeAttribute('href');
                eventLinkEl.style.display = 'none';
            }
        }

        // 3. Themen
        const themesList = document.getElementById('dis-themes');
        themesList.innerHTML = '';
        const themes = JSON.parse(row.dataset.themes || '[]');
        if (themes.length > 0) {
            themesList.style.display = '';
            themes.forEach(t => {
                const li = document.createElement('li');
                li.textContent = t;
                themesList.appendChild(li);
            });
        } else {
            themesList.style.display = 'none';
        }

        // 4. Hashtags
        const hashtagsList = document.getElementById('dis-hashtags');
        hashtagsList.innerHTML = '';
        const hashtags = JSON.parse(row.dataset.hashtags || '[]');
        if (hashtags.length > 0) {
            hashtagsList.style.display = '';
            hashtags.forEach(h => {
                const li = document.createElement('li');
                li.textContent = '#' + h;
                hashtagsList.appendChild(li);
            });
        } else {
            hashtagsList.style.display = 'none';
        }

        // 5. Adresse
        const addressOutPut = document.getElementById('dis-event-loc');
        const street = row.dataset.eventStreet || '';
        const nr     = row.dataset.eventNr || '';
        const plz    = row.dataset.eventPlz || '';
        const city   = row.dataset.eventCity || '';
        if (addressOutPut) {
            if (street && nr && plz && city) {
                addressOutPut.textContent = `${street} ${nr}, ${plz} ${city}`;
                addressOutPut.style.display = '';
            } else {
                addressOutPut.style.display = 'none';
            }
        }

        // 6. Preis
        const preisOutPut = document.getElementById('dis-event-price');
        const minPrice = row.dataset.minPrice;
        const maxPrice = row.dataset.maxPrice;
        if (preisOutPut) {
            if (minPrice && maxPrice) {
                preisOutPut.textContent = `${minPrice}€ - ${maxPrice}€`;
                preisOutPut.style.display = '';
            } else {
                preisOutPut.style.display = 'none';
            }
        }

        if (fieldEvent) fieldEvent.style.display = 'none';
        if (eventDetailModal) {
            eventDetailModal.style.display = 'block';
            panelMode = 'detail';
        }

        const url = new URL(window.location);
        url.searchParams.set('marker', row.dataset.id);
        window.history.pushState({}, '', url);

        const lat = parseFloat(row.dataset.lat);
        const lng = parseFloat(row.dataset.lng);
        centerMapOnEvent(lat, lng);
    }

    if (tableBody) {
        tableBody.addEventListener('click', (e) => {
            const row = e.target.closest('tr[data-id]');
            if (row) openEventDetail(row);
        });
    }

    if (disCloseBtn) {
        disCloseBtn.addEventListener('click', () => {
            if (fieldEvent) fieldEvent.style.display = 'block';
            if (eventDetailModal) {
                eventDetailModal.style.display = 'none';
                panelMode = 'filter';
            }

            const url = new URL(window.location);
            url.searchParams.delete('marker');
            window.history.pushState({}, '', url);
        });
    }

    // ============================================================
    // DEEP-LINK BEIM LADEN
    // ============================================================
    function openMarkerFromQuery() {
        const markerId = params.get('marker');
        if (!markerId) return;

        const row = document.querySelector(`#event-table tbody tr[data-id="${markerId}"]`);
        if (row) {
            openEventDetail(row);
            row.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            panelMode = "filter";
            if (eventDetailModal) eventDetailModal.style.display = 'none';
            if (fieldEvent) fieldEvent.style.display = 'block';

            const url = new URL(window.location);
            url.searchParams.delete('marker');
            window.history.replaceState({}, '', url);
        }
    }

    function autoShowUserCity() {
        const hasMarkerParam = params.has('marker');

        if (!hasMarkerParam && window.MoyageUserCity) {
            showLeafletMap(window.MoyageUserCity);
        }
    }

    openMarkerFromQuery();
    autoShowUserCity();

    document.addEventListener('markerClicked', (e) => {
        const markerId = e.detail.id;
        const row = document.querySelector(`#event-table tbody tr[data-id="${markerId}"]`);
        if (row) {
            openEventDetail(row);
            if (search) search.classList.add('is-open');
            displayFilter = true;
        }
    });
});

// ============================================================
// THEME (Darkmode, Font, Hintergrund)
// ============================================================
const applyProfileTheme = () => {
    const config = window.MoyageConfig;
    if (!config) return;

    const root = document.documentElement;

    if (config.background) {
        root.style.setProperty('--dynamic-bg', `url("${config.background}")`);
    }

    if (config.fontName) {
        const fontStack = `'${config.fontName}', sans-serif`;
        root.style.setProperty('--selected-font', fontStack);
    }

    if (config.darkmode) {
        document.body.classList.add('dark-theme');
    }
};

document.addEventListener('DOMContentLoaded', applyProfileTheme);

// ============================================================
// KARTE AUF EIN EVENT ZENTRIEREN
// ============================================================
function centerMapOnEvent(lat, lng) {
    if (!lat || !lng || isNaN(lat) || isNaN(lng)) return;

    const svgContainer = document.getElementById('svg-germany');
    const mapDiv        = document.getElementById('map');

    if (svgContainer) svgContainer.style.display = 'none';
    if (mapDiv) mapDiv.style.display = 'block';

    if (window._leafletMap) {
        window._leafletMap.setView([lat, lng], 14);
        setTimeout(() => window._leafletMap.invalidateSize(), 50);
    } else {
        const mapContainer = document.getElementById('map');
        if (mapContainer._leaflet_id) {
            mapContainer._leaflet_id = null;
            mapContainer.innerHTML = '';
        }

        window._leafletMap = L.map('map', {
            maxBounds: germanyBounds,
            maxBoundsViscosity: 1.0,
            minZoom: 6,
            maxZoom: 19
        }).setView([lat, lng], 14);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19,
            bounds: germanyBounds
        }).addTo(window._leafletMap);

        enableMarkerRepositioning(window._leafletMap);

        setTimeout(() => window._leafletMap.invalidateSize(), 50);

        loadMarkers();
    }
}
