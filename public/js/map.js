/* ==========================================================================
   BantuNet maps (Leaflet). Loaded only on pages that use <x-leaflet />.

   1. [data-event-map]     Browse page: every initiative as a pin, grouped when close together
   2. [data-location-map]  Initiative page: one pin
   3. [data-pick-map]      NPO form: click or drag to set the pin, "Find address" search

   Text shown to people comes from data-* attributes, so it follows the EN | BM switch.
   ========================================================================== */
(function () {
    'use strict';

    // OpenStreetMap's own tiles: free, no API key. The attribution link is required by OSM.
    const TILES = 'https://tile.openstreetmap.org/{z}/{x}/{y}.png';
    const ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors';
    const MALAYSIA = [[0.85, 99.6], [7.4, 119.3]];
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- helpers ---------- */

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, (c) => (
            { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
        ));
    }

    function baseMap(element, options) {
        const map = L.map(element, Object.assign({
            scrollWheelZoom: false,     // so the page still scrolls; turned on after a click
            zoomSnap: 0.5,
            zoomAnimation: !reduceMotion,
            markerZoomAnimation: !reduceMotion,
            fadeAnimation: !reduceMotion,
        }, options));

        L.tileLayer(TILES, { attribution: ATTRIBUTION, maxZoom: 19 }).addTo(map);

        map.once('click', () => map.scrollWheelZoom.enable());

        return map;
    }

    /** Red BantuNet pin (drawn in map.css, no image files). */
    function pinIcon() {
        return L.divIcon({
            className: 'map-pin',
            html: '<span></span>',
            iconSize: [30, 40],
            iconAnchor: [15, 36],
            popupAnchor: [0, -32],
        });
    }

    function showFailure(canvas, message) {
        canvas.classList.add('is-failed');
        canvas.textContent = message || 'The map could not load.';
    }

    /* ---------- 1. Browse map ---------- */

    function popupHtml(pin, cta) {
        return '<div class="map-popup">'
            + (pin.image ? '<img class="map-popup__img" src="' + escapeHtml(pin.image) + '" alt="" loading="lazy">' : '')
            + '<div class="map-popup__body">'
            + '<p class="map-popup__category">' + escapeHtml(pin.category) + '</p>'
            + '<p class="map-popup__title"><a href="' + escapeHtml(pin.url) + '">' + escapeHtml(pin.title) + '</a></p>'
            + '<p class="map-popup__meta">' + escapeHtml(pin.org) + '</p>'
            + '<p class="map-popup__meta">' + escapeHtml(pin.date) + ' · ' + escapeHtml(pin.place) + '</p>'
            + (pin.spots ? '<p class="map-popup__spots">' + escapeHtml(pin.spots) + '</p>' : '')
            + '<a class="map-popup__cta" href="' + escapeHtml(pin.url) + '">' + escapeHtml(cta) + ' &rarr;</a>'
            + '</div></div>';
    }

    function initEventMap(box) {
        const canvas = box.querySelector('[data-map-canvas]');
        if (!window.L) return showFailure(canvas, box.dataset.failed);

        let pins = [];
        try { pins = JSON.parse(box.dataset.pins || '[]'); } catch (e) { pins = []; }

        const map = baseMap(canvas);

        const group = L.markerClusterGroup
            ? L.markerClusterGroup({
                showCoverageOnHover: false,
                maxClusterRadius: 45,
                spiderfyOnMaxZoom: true,
                animate: !reduceMotion,
                iconCreateFunction: (cluster) => L.divIcon({
                    className: 'map-cluster',
                    html: '<span>' + cluster.getChildCount() + '</span>',
                    iconSize: [42, 42],
                }),
            })
            : L.featureGroup();   // plugin did not load: plain pins still work

        pins.forEach((pin) => {
            L.marker([pin.lat, pin.lng], { icon: pinIcon(), title: pin.title, alt: pin.title, riseOnHover: true })
                .bindPopup(popupHtml(pin, box.dataset.cta || 'View details'), { minWidth: 230, maxWidth: 260 })
                .addTo(group);
        });

        map.addLayer(group);

        if (pins.length) {
            map.fitBounds(group.getBounds(), { padding: [40, 40], maxZoom: 13 });
        } else {
            map.fitBounds(MALAYSIA);
        }

        // "Near me": browsers only share location on https (or localhost), so it stays hidden on http://bantunet.
        const locate = box.querySelector('[data-map-locate]');
        if (locate && navigator.geolocation && window.isSecureContext) {
            locate.hidden = false;
            let me = null;

            locate.addEventListener('click', () => {
                locate.disabled = true;

                navigator.geolocation.getCurrentPosition((position) => {
                    const here = [position.coords.latitude, position.coords.longitude];
                    if (me) me.remove();
                    me = L.circleMarker(here, { radius: 9, className: 'map-me' }).addTo(map);
                    map.flyTo(here, 11, { animate: !reduceMotion });
                    locate.disabled = false;
                }, () => {
                    locate.disabled = false;
                    locate.querySelector('[data-map-locate-text]').textContent = box.dataset.locateFailed;
                }, { timeout: 10000, maximumAge: 300000 });
            });
        }
    }

    /* ---------- 2. One pin (initiative page) ---------- */

    function initLocationMap(canvas) {
        if (!window.L) return showFailure(canvas, canvas.dataset.failed);

        const point = [parseFloat(canvas.dataset.lat), parseFloat(canvas.dataset.lng)];
        const map = baseMap(canvas, { dragging: !L.Browser.mobile, tap: false });

        map.setView(point, parseFloat(canvas.dataset.zoom) || 14);
        L.marker(point, { icon: pinIcon(), keyboard: false, title: canvas.dataset.title || '' }).addTo(map);
    }

    /* ---------- 3. NPO pin picker ---------- */

    function initPickMap(box) {
        const canvas = box.querySelector('[data-map-canvas]');
        const latInput = document.getElementById(box.dataset.latInput);
        const lngInput = document.getElementById(box.dataset.lngInput);
        const status = box.querySelector('[data-pick-status]');
        const findButton = box.querySelector('[data-pick-find]');
        const clearButton = box.querySelector('[data-pick-clear]');
        const stateSelect = document.getElementById(box.dataset.stateInput);
        const locationInput = document.getElementById(box.dataset.locationInput);

        if (!window.L) {
            if (findButton) findButton.disabled = true;
            return showFailure(canvas, box.dataset.failed);
        }

        let views = {};
        try { views = JSON.parse(box.dataset.states || '{}'); } catch (e) { views = {}; }

        const map = baseMap(canvas);
        let marker = null;
        let placed = latInput.value !== '' && lngInput.value !== '';

        const say = (text) => { if (status) status.textContent = text; };

        const save = (latLng) => {
            latInput.value = latLng.lat.toFixed(6);
            lngInput.value = latLng.lng.toFixed(6);
            placed = true;
            if (clearButton) clearButton.hidden = false;
        };

        const place = (latLng, zoom) => {
            if (!marker) {
                marker = L.marker(latLng, { icon: pinIcon(), draggable: true, autoPan: true }).addTo(map);
                marker.on('dragend', () => { save(marker.getLatLng()); say(box.dataset.msgPlaced); });
            }
            marker.setLatLng(latLng);
            save(L.latLng(latLng));
            if (zoom) map.setView(latLng, zoom, { animate: !reduceMotion });
        };

        const showState = () => {
            const view = views[stateSelect?.value];
            view ? map.setView([view[0], view[1]], view[2]) : map.fitBounds(MALAYSIA);
        };

        // Starting view
        if (placed) {
            place([parseFloat(latInput.value), parseFloat(lngInput.value)], 15);
        } else {
            showState();
            if (clearButton) clearButton.hidden = true;
        }

        map.on('click', (e) => { place(e.latlng); say(box.dataset.msgPlaced); });

        // New state chosen and no pin yet → show that state
        stateSelect?.addEventListener('change', () => { if (!placed) showState(); });

        clearButton?.addEventListener('click', () => {
            if (marker) { marker.remove(); marker = null; }
            latInput.value = '';
            lngInput.value = '';
            placed = false;
            clearButton.hidden = true;
            showState();
            say(box.dataset.msgCleared);
        });

        // "Find address": OpenStreetMap's free Nominatim search (only the venue text is sent).
        findButton?.addEventListener('click', async () => {
            const query = [locationInput?.value, stateSelect?.value, 'Malaysia'].filter(Boolean).join(', ');
            if (!locationInput?.value.trim()) { say(box.dataset.msgNeedVenue); locationInput?.focus(); return; }

            findButton.disabled = true;
            say(box.dataset.msgSearching);

            try {
                const url = 'https://nominatim.openstreetmap.org/search?format=jsonv2&limit=1&countrycodes=my&q=' + encodeURIComponent(query);
                const response = await fetch(url, { headers: { Accept: 'application/json' } });
                const results = response.ok ? await response.json() : [];

                if (results.length) {
                    place([parseFloat(results[0].lat), parseFloat(results[0].lon)], 16);
                    say(box.dataset.msgFound);
                } else {
                    showState();
                    say(box.dataset.msgNotFound);
                }
            } catch (e) {
                say(box.dataset.msgNotFound);
            } finally {
                findButton.disabled = false;
            }
        });
    }

    /* ---------- start ---------- */

    // Leaflet and the cluster plugin are deferred too; DOMContentLoaded waits for all of them.
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('[data-event-map]').forEach(initEventMap);
        document.querySelectorAll('[data-location-map]').forEach(initLocationMap);
        document.querySelectorAll('[data-pick-map]').forEach(initPickMap);
    });
})();