@extends('layouts.app')

@section('title', 'Live GPS Tracking — ' . $equipment->name)

@section('content')
<div class="container py-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-danger bg-opacity-10 text-danger fw-bold px-3 py-1 rounded-pill mb-1">
                <i class="fa-solid fa-satellite-dish me-1"></i> Live Telemetry Feed
            </span>
            <h3 class="fw-extrabold text-dark mb-0">GPS Tracking: {{ $equipment->name }}</h3>
            <p class="text-muted small mb-0">{{ $equipment->brand }} • {{ $equipment->equipment_code }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('customer.bookings') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-arrow-left me-1"></i> Back to Bookings
            </a>
        </div>
    </div>

    <!-- Telemetry Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="small text-muted mb-1">Machine Status</div>
                <span class="badge bg-success text-uppercase fs-6">{{ str_replace('_', ' ', $equipment->status) }}</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="small text-muted mb-1">Current Speed</div>
                <div class="h4 fw-bold text-dark mb-0"><span id="liveSpeed">0.0</span> <small class="text-muted fs-6">km/h</small></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="small text-muted mb-1">GPS Telemetry Battery</div>
                <div class="h4 fw-bold text-success mb-0"><i class="fa-solid fa-battery-three-quarters me-1"></i> 98%</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="small text-muted mb-1">Current Location</div>
                <div class="small fw-bold text-dark text-truncate">{{ $equipment->current_location_name }}</div>
            </div>
        </div>
    </div>

    <!-- Live Map Container -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white p-2">
        <div id="equipmentMap" style="height: 520px; width: 100%; border-radius: 12px;"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const lat = {{ $equipment->latitude ?? 12.5218 }};
        const lng = {{ $equipment->longitude ?? 76.8951 }};

        const map = L.map('equipmentMap').setView([lat, lng], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(map);

        // Custom Tractor Icon Marker
        const tractorIcon = L.divIcon({
            className: 'custom-div-icon',
            html: "<div style='background-color:#15803d; color:white; border-radius:50%; width:44px; height:44px; display:flex; align-items:center; justify-content:center; border:3px solid white; box-shadow:0 3px 10px rgba(0,0,0,0.3);'><i class='fa-solid fa-tractor fs-5'></i></div>",
            iconSize: [44, 44],
            iconAnchor: [22, 22]
        });

        const marker = L.marker([lat, lng], { icon: tractorIcon }).addTo(map);
        marker.bindPopup("<b>{{ $equipment->name }}</b><br><i class='fa-solid fa-location-dot text-danger'></i> {{ $equipment->current_location_name }}<br><span class='badge bg-success mt-1'>Working in Farm</span>").openPopup();

        // Draw Breadcrumb History Line
        const routePoints = @json($routeHistory);
        if (routePoints && routePoints.length > 1) {
            const polylinePoints = routePoints.map(p => [p.latitude, p.longitude]);
            const polyline = L.polyline(polylinePoints, { color: '#15803d', weight: 4, opacity: 0.8, dashArray: '6, 8' }).addTo(map);
            map.fitBounds(polyline.getBounds(), { padding: [40, 40] });
        }
    });
</script>
@endsection
