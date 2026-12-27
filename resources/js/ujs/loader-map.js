// Globaler Cache für die Kartendaten
const mapCache = {};
let currentMapLayer = 'germany';
let markerLayer = null; // Layer-Gruppe für Event/Activity/Private Marker

const germanyBounds = L.latLngBounds(
    [47.2, 5.8],   // Süd-West
    [55.1, 15.1]   // Nord-Ost
);

// ============================================================
async function initGermanyMap() {
    const container = document.getElementById('svg-germany');
    const tooltip   = document.getElementById('map-tooltip');
    if (!container || !tooltip) return;

    try {
        const response = await fetch('/json/regions/germany/germany');
        if (!response.ok) throw new Error(`Server-Fehler: ${response.status}`);
        const germanyData = await response.json();
        mapCache['germany'] = germanyData;
        currentMapLayer = 'germany';
        renderMapData(container, tooltip, germanyData);
    } catch (error) {
        console.error('Fehler beim Laden der Deutschlandkarte:', error);
        container.innerHTML = `<p style="color: red; padding: 1rem;">Karte konnte nicht geladen werden.</p>`;
    }
}

// ============================================================
function renderMapData(container, tooltip, mapData) {
    if (!mapData) return;

    const regions = mapData.regions ? mapData.regions : mapData;

    let finalViewBox = "0 0 800 900";
    if (mapData.metadata?.viewBox) {
        finalViewBox = mapData.metadata.viewBox;
    } else if (mapCache['germany']?.metadata?.viewBox) {
        finalViewBox = mapCache['germany'].metadata.viewBox;
    }

    let svgHtml = `<svg id="current-map-svg" xmlns="http://www.w3.org/2000/svg" viewBox="${finalViewBox}" width="100%">`;

    Object.keys(regions).forEach(key => {
        const region = regions[key];
        if (['metadata', 'viewBox', 'type', 'name'].includes(key)) return;

        let regionName    = key;
        let elementType   = 'path';
        let geoDataEntries = [];

        if (region && typeof region === 'object') {
            regionName    = region.name || key;
            elementType   = region.type || 'path';
            const rawData = region.data || region.points;
            if (Array.isArray(rawData))       geoDataEntries = rawData;
            else if (typeof rawData === 'string') geoDataEntries = [rawData];
        } else if (typeof region === 'string') {
            geoDataEntries = [region];
            regionName     = regions.name || 'Unbekannte Region';
        }

        geoDataEntries.forEach((geoData, index) => {
            if (!geoData) return;
            const uniqueId = `region-${key}${index > 0 ? '-' + index : ''}`;

            if (elementType === 'polygon') {
                svgHtml += `<polygon points="${geoData}" id="${uniqueId}" class="map-region" data-id="${key}" data-name="${regionName}"></polygon>`;
            } else {
                svgHtml += `<path d="${geoData}" id="${uniqueId}" class="map-region" data-id="${key}" data-name="${regionName}"></path>`;
            }
        });
    });

    svgHtml += `</svg>`;
    container.innerHTML = svgHtml;

    if (currentMapLayer !== 'germany') {
        const svgElement = container.querySelector('#current-map-svg');
        if (svgElement && !mapData.metadata?.viewBox) {
            const bbox    = svgElement.getBBox();
            const padding = 20;
            svgElement.setAttribute('viewBox', `${bbox.x - padding} ${bbox.y - padding} ${bbox.width + padding * 2} ${bbox.height + padding * 2}`);
        }
    }

    setupMapInteractivity(container, tooltip);
}

// ============================================================
function setupMapInteractivity(container, tooltip) {
    const regions = container.querySelectorAll('.map-region');
    const wrapper = document.getElementById('map-wraper');

    regions.forEach(region => {

        region.addEventListener('mouseenter', () => {
            const currentName = region.dataset.name;
            if (!currentName) return;
            container.querySelectorAll(`.map-region[data-name="${currentName}"]`)
                .forEach(el => el.classList.add('is-highlighted'));
            tooltip.textContent = currentName;
            tooltip.style.display = 'block';
        });

        region.addEventListener('mousemove', (e) => {
            if (!wrapper) return;
            const rect = wrapper.getBoundingClientRect();
            tooltip.style.left = `${e.clientX - rect.left + 15}px`;
            tooltip.style.top  = `${e.clientY - rect.top  + 15}px`;
        });

        region.addEventListener('mouseleave', () => {
            const currentName = region.dataset.name;
            if (!currentName) return;
            container.querySelectorAll(`.map-region[data-name="${currentName}"]`)
                .forEach(el => el.classList.remove('is-highlighted'));
            tooltip.style.display = 'none';
        });

        region.addEventListener('click', async (e) => {
            const id   = e.target.dataset.id;
            const name = e.target.dataset.name;
            tooltip.style.display = 'none';

            document.dispatchEvent(new CustomEvent('regionChanged', {
                detail: { id, name, currentLayer: currentMapLayer }
            }));

            if (currentMapLayer === 'germany') {
                currentMapLayer = id;

                if (mapCache[id]) {
                    renderMapData(container, tooltip, mapCache[id]);
                    updateBackButton(true, container, tooltip);
                    return;
                }

                try {
                    container.innerHTML = `<p style="padding: 1rem;">Lade Detailkarte für ${name}...</p>`;
                    const response = await fetch(`/json/regions/germany/germany/${id}.json`);
                    if (!response.ok) throw new Error(`Status: ${response.status}`);
                    const regionMapData = await response.json();
                    mapCache[id] = regionMapData;
                    renderMapData(container, tooltip, regionMapData);
                    updateBackButton(true, container, tooltip);
                } catch (error) {
                    console.error(`Fehler beim Laden der Unterkarte (${id}):`, error);
                    container.innerHTML = `<p style="color: orange; padding: 1rem;">Keine Detailkarte für ${name} hinterlegt.</p>`;
                    setTimeout(() => {
                        currentMapLayer = 'germany';
                        renderMapData(container, tooltip, mapCache['germany']);
                    }, 1500);
                }

            } else {
                showLeafletMap(name);
            }
        });
    });
}

const MARKER_SIZES = { event: 38, activity: 32, private: 26 };

function getMarkerIcon(marker) {
    const type = ['event', 'activity'].includes(marker.type) ? marker.type : 'private';
    const size = MARKER_SIZES[type];

    // Nur den Pfad nehmen, damit Host und Port der aktuellen Seite gelten
    let src = null;
    if (marker.image_url) {
        try {
            src = new URL(marker.image_url, window.location.origin).pathname;
        } catch (e) {
            src = null;
        }
    }

    const img = src
        ? `<img src="${encodeURI(src)}" alt="" onerror="this.style.display='none'">`
        : '';

    return L.divIcon({
        className: `marker-image marker-image--${type}`,
        html: img,
        iconSize: [size, size],
        iconAnchor: [size / 2, size / 2],
    });
}

// ============================================================
// MARKER PER LINKSKLICK VERSCHIEBEN
// ============================================================
function enableMarkerRepositioning(map) {
    map.on('click', (e) => {
        const { lat, lng } = e.latlng;

        if (window._leafletMarker) {
            window._leafletMarker.setLatLng([lat, lng]);
        } else {
            window._leafletMarker = L.marker([lat, lng]).addTo(map);
        }

        window._leafletMarker
            .bindPopup('Ausgewählter Standort')
            .openPopup();

        // Stadt-Suchfeld leeren, da die Koordinaten nicht mehr zur Stadt passen
        const searchInput = document.querySelector('#search-map input');
        if (searchInput) searchInput.value = '';

        // Radius-Kreis + Filter in events.js aktualisieren
        document.dispatchEvent(new CustomEvent('markerMoved'));
    });
}

// ============================================================
async function showLeafletMap(name) {
    const cleanName    = name.replace(/_/g, ' ').trim();
    const svgContainer = document.getElementById('svg-germany');
    const mapDiv       = document.getElementById('map');

    let lat, lng;
    try {
        const response = await fetch(
            `https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(cleanName + ', Deutschland')}&format=json&limit=1`,
            { headers: { 'Accept-Language': 'de' } }
        );
        const results = await response.json();
        if (!results.length) {
            console.warn(`Nominatim: Kein Ergebnis für "${name}"`);
            return;
        }
        lat = parseFloat(results[0].lat);
        lng = parseFloat(results[0].lon);
    } catch (error) {
        console.error('Nominatim-Fehler:', error);
        return;
    }

    svgContainer.style.display = 'none';
    mapDiv.style.display = 'block';

    updateBackButton(false, null, null);
    const backBtn = document.createElement('button');
    backBtn.id = 'map-back-btn';
    backBtn.textContent = '← Zurück zur Kreisauswahl';
    backBtn.style.cssText = 'position: absolute; top: 85vh; left: 20px; z-index: 5; padding: 10px 15px; background: #001d75; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;';
    backBtn.addEventListener('click', () => {
        if (window._leafletMap) {
            window._leafletMap.remove();
            window._leafletMap = null;
            markerLayer = null; // Reset beim Zurückgehen
        }
        mapDiv.style.display = 'none';
        svgContainer.style.display = 'block';
        backBtn.remove();
        const tooltip = document.getElementById('map-tooltip');
        renderMapData(svgContainer, tooltip, mapCache[currentMapLayer]);
        updateBackButton(true, svgContainer, tooltip);
    });
    document.getElementById('map-wraper').appendChild(backBtn);

    if (window._leafletMap) {
        window._leafletMap.setView([lat, lng], 11);
        window._leafletMap.invalidateSize();
    } else {
        const mapContainer = document.getElementById('map');
        if (mapContainer._leaflet_id) {
            mapContainer._leaflet_id = null;
            mapContainer.innerHTML   = '';
        }

        window._leafletMap = L.map('map', {
            maxBounds: germanyBounds,
            maxBoundsViscosity: 1.0,
            minZoom: 6,
            maxZoom: 19
        }).setView([lat, lng], 15);

        window._leafletMap.on('zoomend', () => {
            const zoom = window._leafletMap.getZoom();

            if (zoom <= 8) {
                returnToGermanyMap();
            }
        });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>',
            maxZoom: 19,
            bounds: germanyBounds
        }).addTo(window._leafletMap);

        enableMarkerRepositioning(window._leafletMap);

        setTimeout(() => window._leafletMap.invalidateSize(), 50);
    }

    if (window._leafletMarker) window._leafletMarker.remove();
    window._leafletMarker = L.marker([lat, lng])
        .addTo(window._leafletMap)
        .bindPopup(`<b>${name}</b>`)
        .openPopup();

    // Event auslösen, damit events.js Radius-Kreis + Filter aktualisieren kann
    document.dispatchEvent(new CustomEvent('markerMoved'));

    // Marker aus der DB laden — ERST wenn die Leaflet-Karte existiert
    loadMarkers();
}

// ============================================================
// MARKER (aus der DB) LADEN & ANZEIGEN
// ============================================================
async function loadMarkers() {
    if (!window._leafletMap) return;

    if (markerLayer) {
        window._leafletMap.removeLayer(markerLayer);
        markerLayer = null;
    }

    try {
        const response = await fetch('/api/markers/data', {
            headers: { 'Accept': 'application/json' },
            credentials: 'same-origin',
        });

        if (!response.ok) {
            throw new Error(`Marker konnten nicht geladen werden (HTTP ${response.status})`);
        }

        const markers = await response.json();

        markerLayer = L.layerGroup();

        markers.forEach(marker => {
            const icon = getMarkerIcon(marker);
            const leafletMarker = L.marker([marker.lat, marker.lng], { icon });

            // Klick auf Marker → Custom Event auslösen (öffnet Detailansicht in events.js)
            if (marker.type !== 'private') {
                leafletMarker.on('click', () => {
                    document.dispatchEvent(new CustomEvent('markerClicked', {
                        detail: { id: marker.id }
                    }));
                });
            }

            markerLayer.addLayer(leafletMarker);
        });

        markerLayer.addTo(window._leafletMap);
    } catch (error) {
        console.error('Fehler beim Laden der Marker:', error);
    }
}
// ============================================================
function updateBackButton(show, container, tooltip) {
    let btn = document.getElementById('map-back-btn');

    if (show) {
        if (!btn) {
            btn = document.createElement('button');
            btn.id = 'map-back-btn';
            btn.textContent = '← Zurück zur Gesamtansicht';
            btn.style.cssText = 'position: absolute; top: 85vh; left: 20px; z-index: 5; padding: 10px 15px; background: #001d75; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold;';
            btn.addEventListener('click', () => {
                currentMapLayer = 'germany';
                renderMapData(container, tooltip, mapCache['germany']);
                updateBackButton(false, container, tooltip);

                const mapDiv = document.getElementById('map');
                if (mapDiv) mapDiv.style.display = 'none';
                if (container) container.style.display = 'block';
            });
            document.getElementById('map-wraper').appendChild(btn);
        }
    } else {
        if (btn) btn.remove();
    }
}

// ============================================================
function initSearchMap() {
    const input  = document.querySelector('#search-map input');
    const button = document.querySelector('#search-map button');

    if (!input || !button) return;

    const doSearch = () => {
        const query = input.value.trim();
        if (!query) return;
        showLeafletMap(query);
    };

    button.addEventListener('click', doSearch);
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter') doSearch();
    });
}

function returnToGermanyMap() {
    const mapDiv = document.getElementById('map');
    const svgContainer = document.getElementById('svg-germany');
    const tooltip = document.getElementById('map-tooltip');
    const backBtn = document.getElementById('map-back-btn');

    if (window._leafletMap) {
        window._leafletMap.remove();
        window._leafletMap = null;
    }

    window._leafletMarker = null;
    markerLayer = null;

    if (mapDiv) {
        mapDiv.style.display = 'none';
        mapDiv.innerHTML = '';
    }

    if (svgContainer) {
        svgContainer.style.display = 'block';
    }

    if (backBtn) {
        backBtn.remove();
    }

    currentMapLayer = 'germany';

    if (mapCache['germany']) {
        renderMapData(
            svgContainer,
            tooltip,
            mapCache['germany']
        );
    }

    updateBackButton(false, svgContainer, tooltip);
}

document.addEventListener('DOMContentLoaded', () => {
    initGermanyMap();
    initSearchMap();
});

// ============================================================
// EXPORTS (für Nutzung in events.js)
// ============================================================
export { germanyBounds, loadMarkers, showLeafletMap, updateBackButton, enableMarkerRepositioning };
