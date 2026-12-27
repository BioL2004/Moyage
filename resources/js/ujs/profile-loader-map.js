// ============================================================
// PROFIL – Stadt per Leaflet (Tippen ODER Klick auf die Karte)
// ============================================================

const cityInput  = document.getElementById('city');
const cityMapDiv = document.getElementById('profile-city-map');

let cityMap = null;
let cityMarker = null;

function initCityMap() {
    if (!cityMapDiv) return;

    const savedCity = cityInput.value.trim();

    cityMap = L.map('profile-city-map').setView([51.1657, 10.4515], 6);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap',
        maxZoom: 19
    }).addTo(cityMap);

    // Klick auf die Karte setzt/verschiebt den Marker
    cityMap.on('click', (e) => {
        const lat = e.latlng.lat;
        const lng = e.latlng.lng;

        if (cityMarker) {
            cityMarker.setLatLng([lat, lng]);
        } else {
            cityMarker = L.marker([lat, lng]).addTo(cityMap);
        }

        reverseGeocodeCity(lat, lng);
    });

    // Falls bereits eine Stadt gespeichert ist, direkt anzeigen
    if (savedCity) {
        geocodeCity(savedCity);
    }

    setTimeout(() => cityMap.invalidateSize(), 100);
}

// Stadt → Koordinaten (Nominatim)
async function geocodeCity(city) {
    if (!city.trim()) return;

    try {
        const response = await fetch(
            `https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(city + ', Deutschland')}&format=json&limit=1`,
            { headers: { 'Accept-Language': 'de' } }
        );
        const results = await response.json();

        if (!results.length) {
            console.warn('Nominatim: Keine Koordinaten gefunden für', city);
            return;
        }

        const lat = parseFloat(results[0].lat);
        const lng = parseFloat(results[0].lon);

        cityMap.setView([lat, lng], 12);

        if (cityMarker) {
            cityMarker.setLatLng([lat, lng]);
        } else {
            cityMarker = L.marker([lat, lng]).addTo(cityMap);
        }
    } catch (error) {
        console.error('Nominatim-Fehler:', error);
    }
}

// Koordinaten → Stadt (Reverse Geocoding, für Kartenklick)
async function reverseGeocodeCity(lat, lng) {
    try {
        const response = await fetch(
            `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json&addressdetails=1`,
            { headers: { 'Accept-Language': 'de' } }
        );
        const data = await response.json();

        const address = data.address || {};

        const city = address.city
            || address.town
            || address.village
            || address.municipality
            || address.hamlet
            || '';

        if (city) {
            cityInput.value = city;
        }
    } catch (error) {
        console.error('Reverse-Geocoding-Fehler:', error);
    }
}

if (cityInput) {
    let debounceTimer;

    cityInput.addEventListener('input', () => {
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            geocodeCity(cityInput.value);
        }, 800);
    });
}

document.addEventListener('DOMContentLoaded', initCityMap);
