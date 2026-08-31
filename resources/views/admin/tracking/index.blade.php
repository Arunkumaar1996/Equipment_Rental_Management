@extends('layouts.admin')

@section('title', 'Live GPS Fleet Tracking — AgriRent Pro')
@section('page_title', 'Real-Time GPS Fleet Tracking Dashboard')

@section('content')
<div class="row g-4">
    <!-- Fleet List Sidebar -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white mb-3" style="max-height: 700px; overflow-y: auto;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-satellite-dish text-danger me-2"></i> Fleet GPS Markers ({{ $equipmentList->count() }})</h6>
                <span class="badge bg-success">Live GPS</span>
            </div>

            <div class="list-group list-group-flush gap-2">
                @foreach($equipmentList as $eq)
                    <div class="list-group-item list-group-item-action rounded-3 border p-3 cursor-pointer" onclick="focusMachine({{ $eq->id }}, {{ $eq->latitude }}, {{ $eq->longitude }}, '{{ addslashes($eq->name) }}', '{{ $eq->status }}', '{{ addslashes($eq->current_location_name) }}')">
                        <div class="d-flex justify-content-between align-items-start mb-1">
                            <h6 class="fw-bold text-dark mb-0">{{ $eq->name }}</h6>
                            <span class="badge bg-{{ $eq->status === 'on_rent' ? 'primary' : ($eq->status === 'available' ? 'success' : 'danger') }} text-uppercase" style="font-size: 0.65rem;">
                                {{ str_replace('_', ' ', $eq->status) }}
                            </span>
                        </div>
                        <div class="small text-muted mb-2">{{ $eq->equipment_code }} • {{ $eq->brand }}</div>
                        <div class="small text-secondary text-truncate mb-2">
                            <i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $eq->current_location_name }}
                        </div>
                        <div class="d-flex justify-content-between align-items-center small pt-2 border-top">
                            <span class="text-muted"><i class="fa-solid fa-battery-three-quarters text-success me-1"></i> 98% Battery</span>
                            <span class="text-primary fw-semibold"><i class="fa-solid fa-gauge me-1"></i> 0 km/h</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Live Map Container -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white p-2">
            <div id="adminFleetMap" style="height: 680px; width: 100%; border-radius: 12px;"></div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    let map, markers = {}, activePolyline = null;

    document.addEventListener("DOMContentLoaded", function () {
        const defaultLat = 12.5218;
        const defaultLng = 76.8951;

        map = L.map('adminFleetMap').setView([defaultLat, defaultLng], 10);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        const machines = @json($equipmentList);

        machines.forEach(eq => {
            if (eq.latitude && eq.longitude) {
                const color = eq.status === 'on_rent' ? '#2563eb' : (eq.status === 'available' ? '#15803d' : '#dc2626');

                const icon = L.divIcon({
                    className: 'custom-fleet-marker',
                    html: `<div style="background-color:${color}; color:white; border-radius:50%; width:40px; height:40px; display:flex; align-items:center; justify-content:center; border:3px solid white; box-shadow:0 3px 10px rgba(0,0,0,0.3); font-size:16px;"><i class="fa-solid fa-tractor"></i></div>`,
                    iconSize: [40, 40],
                    iconAnchor: [20, 20]
                });

                const marker = L.marker([eq.latitude, eq.longitude], { icon: icon }).addTo(map);

                const popupContent = `
                    <div style="min-width: 180px;">
                        <h6 style="margin-bottom:4px; font-weight:bold;">${eq.name}</h6>
                        <div style="font-size:12px; color:#64748b; margin-bottom:6px;">Code: ${eq.equipment_code}</div>
                        <div style="font-size:12px; margin-bottom:6px;"><i class="fa-solid fa-location-dot" style="color:#ef4444;"></i> ${eq.current_location_name}</div>
                        <span class="badge bg-success" style="text-transform:uppercase;">${eq.status}</span>
                    </div>
                `;

                marker.bindPopup(popupContent);
                markers[eq.id] = marker;
            }
        });
    });

    function focusMachine(id, lat, lng, name, status, location) {
        if (map && lat && lng) {
            map.flyTo([lat, lng], 14, { duration: 1.2 });
            if (markers[id]) {
                markers[id].openPopup();
            }

            // Fetch breadcrumb telemetry history
            $.ajax({
                url: '/admin/tracking/' + id + '/coordinates',
                type: 'GET',
                dataType: 'json',
                success: function(res) {
                    if (res.success && res.breadcrumbs && res.breadcrumbs.length > 1) {
                        if (activePolyline) {
                            map.removeLayer(activePolyline);
                        }
                        const pts = res.breadcrumbs.map(b => [b.latitude, b.longitude]);
                        activePolyline = L.polyline(pts, { color: '#2563eb', weight: 4, opacity: 0.8, dashArray: '5, 8' }).addTo(map);
                    }
                }
            });
        }
    }
</script>
@endsection
