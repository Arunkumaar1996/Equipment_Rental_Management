<!-- Interactive Leaflet Map Location Picker Modal -->
<div class="modal fade" id="mapPickerModal" tabindex="-1" aria-labelledby="mapPickerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header bg-success text-white py-3 border-0" style="background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-map-location-dot fs-5 text-warning"></i>
                    <h5 class="modal-title fw-bold mb-0" id="mapPickerModalLabel">Pick Farm / Field Location on Map</h5>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <!-- Search & Quick GPS Detect -->
                <div class="row g-2 mb-3">
                    <div class="col-md-8">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-light"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                            <input type="text" id="mapSearchInput" class="form-control" placeholder="Search village, town, or landmark...">
                            <button class="btn btn-outline-secondary" type="button" onclick="searchLocation()">Search</button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <button type="button" class="btn btn-sm btn-outline-success w-100" onclick="detectCurrentLocation()">
                            <i class="fa-solid fa-crosshairs me-1"></i> Use My GPS Location
                        </button>
                    </div>
                </div>

                <!-- Leaflet Map Container -->
                <div id="locationPickerMap" style="height: 380px; width: 100%; border-radius: 10px; border: 1px solid #cbd5e1;"></div>

                <!-- Live Selection Info Box -->
                <div class="p-3 bg-light rounded-3 mt-3 border">
                    <div class="row g-2 small">
                        <div class="col-md-6">
                            <span class="text-muted">Selected Coordinates:</span>
                            <div class="fw-bold text-dark font-monospace" id="displayCoords">12.521800, 76.895100</div>
                        </div>
                        <div class="col-md-6" id="distanceInfoBox">
                            <span class="text-muted">Distance from Machinery Base:</span>
                            <div class="fw-bold text-success fs-6" id="displayDistance">0.0 KM</div>
                        </div>
                        <div class="col-12 mt-1">
                            <span class="text-muted">Estimated Address / Landmark:</span>
                            <div class="fw-semibold text-dark" id="displayAddress">Loading address...</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top bg-light py-2">
                <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-sm btn-agri-primary px-4" onclick="confirmMapSelection()">
                    <i class="fa-solid fa-check me-1"></i> Apply This Location
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let pickerMap = null;
    let pickerMarker = null;
    let baseDepotLat = 12.5218;
    let baseDepotLng = 76.8951;
    let currentSelectedLat = 12.5218;
    let currentSelectedLng = 76.8951;
    let currentSelectedAddress = '';
    let currentCalculatedKm = 10;
    let onLocationConfirmedCallback = null;

    function initMapPicker(options = {}) {
        baseDepotLat = options.depotLat || 12.5218;
        baseDepotLng = options.depotLng || 76.8951;
        currentSelectedLat = options.initialLat || baseDepotLat;
        currentSelectedLng = options.initialLng || baseDepotLng;
        onLocationConfirmedCallback = options.onConfirm || null;

        const modalEl = document.getElementById('mapPickerModal');
        const modal = new bootstrap.Modal(modalEl);
        modal.show();

        modalEl.addEventListener('shown.bs.modal', function () {
            if (!pickerMap) {
                pickerMap = L.map('locationPickerMap').setView([currentSelectedLat, currentSelectedLng], 12);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(pickerMap);

                // Add Depot Base Hub Marker (Amber)
                if (options.showDepot !== false) {
                    const depotIcon = L.divIcon({
                        className: 'custom-depot-icon',
                        html: "<div style='background-color:#d97706; color:white; border-radius:50%; width:32px; height:32px; display:flex; align-items:center; justify-content:center; border:2px solid white; box-shadow:0 2px 6px rgba(0,0,0,0.3);'><i class='fa-solid fa-warehouse' style='font-size:13px;'></i></div>",
                        iconSize: [32, 32],
                        iconAnchor: [16, 16]
                    });
                    const depotMarker = L.marker([baseDepotLat, baseDepotLng], { icon: depotIcon }).addTo(pickerMap);
                    depotMarker.bindPopup("<b>Machinery Base Hub</b><br>Equipment Current Station");
                }

                // Add Draggable Target Location Pin (Forest Green)
                const pinIcon = L.divIcon({
                    className: 'custom-picker-pin',
                    html: "<div style='background-color:#15803d; color:white; border-radius:50%; width:38px; height:38px; display:flex; align-items:center; justify-content:center; border:3px solid white; box-shadow:0 3px 8px rgba(0,0,0,0.35); font-size:16px;'><i class='fa-solid fa-location-dot'></i></div>",
                    iconSize: [38, 38],
                    iconAnchor: [19, 19]
                });

                pickerMarker = L.marker([currentSelectedLat, currentSelectedLng], {
                    draggable: true,
                    icon: pinIcon
                }).addTo(pickerMap);

                pickerMarker.on('dragend', function (e) {
                    const pos = e.target.getLatLng();
                    updateSelection(pos.lat, pos.lng);
                });

                pickerMap.on('click', function (e) {
                    pickerMarker.setLatLng(e.latlng);
                    updateSelection(e.latlng.lat, e.latlng.lng);
                });
            } else {
                pickerMap.invalidateSize();
                pickerMap.setView([currentSelectedLat, currentSelectedLng], 12);
                if (pickerMarker) {
                    pickerMarker.setLatLng([currentSelectedLat, currentSelectedLng]);
                }
            }

            updateSelection(currentSelectedLat, currentSelectedLng);
        }, { once: true });
    }

    function calculateHaversineKm(lat1, lon1, lat2, lon2) {
        const R = 6371; // Radius of earth in KM
        const dLat = (lat2 - lat1) * Math.PI / 180;
        const dLon = (lon2 - lon1) * Math.PI / 180;
        const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                  Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                  Math.sin(dLon/2) * Math.sin(dLon/2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
        const roadDistanceFactor = 1.25; // 25% road curve factor over aerial straight line
        return Math.max(1, Math.round((R * c * roadDistanceFactor) * 10) / 10);
    }

    function updateSelection(lat, lng) {
        currentSelectedLat = lat;
        currentSelectedLng = lng;
        document.getElementById('displayCoords').innerText = lat.toFixed(6) + ', ' + lng.toFixed(6);

        currentCalculatedKm = calculateHaversineKm(baseDepotLat, baseDepotLng, lat, lng);
        document.getElementById('displayDistance').innerText = currentCalculatedKm + ' KM';

        // Reverse Geocoding with OpenStreetMap Nominatim
        document.getElementById('displayAddress').innerText = 'Resolving village & farm address...';
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=16&addressdetails=1`)
            .then(res => res.json())
            .then(data => {
                if (data && data.display_name) {
                    currentSelectedAddress = data.display_name;
                    document.getElementById('displayAddress').innerText = data.display_name;
                } else {
                    currentSelectedAddress = `Farm Location (${lat.toFixed(4)}, ${lng.toFixed(4)})`;
                    document.getElementById('displayAddress').innerText = currentSelectedAddress;
                }
            })
            .catch(() => {
                currentSelectedAddress = `Farm Location (${lat.toFixed(4)}, ${lng.toFixed(4)})`;
                document.getElementById('displayAddress').innerText = currentSelectedAddress;
            });
    }

    function searchLocation() {
        const query = document.getElementById('mapSearchInput').value.trim();
        if (!query) return;

        fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`)
            .then(res => res.json())
            .then(results => {
                if (results && results.length > 0) {
                    const r = results[0];
                    const lat = parseFloat(r.lat);
                    const lon = parseFloat(r.lon);
                    pickerMap.flyTo([lat, lon], 13);
                    pickerMarker.setLatLng([lat, lon]);
                    updateSelection(lat, lon);
                } else {
                    alert('Location not found. Try searching with village or district name.');
                }
            });
    }

    function detectCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                pickerMap.flyTo([lat, lng], 14);
                pickerMarker.setLatLng([lat, lng]);
                updateSelection(lat, lng);
            }, function (error) {
                alert('Could not access device GPS. Please click or search on the map manually.');
            }, { enableHighAccuracy: true });
        } else {
            alert('Geolocation is not supported by your browser.');
        }
    }

    function confirmMapSelection() {
        const modalEl = document.getElementById('mapPickerModal');
        const modal = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

        if (typeof onLocationConfirmedCallback === 'function') {
            onLocationConfirmedCallback({
                lat: currentSelectedLat,
                lng: currentSelectedLng,
                distanceKm: currentCalculatedKm,
                address: currentSelectedAddress
            });
        }
    }
</script>
