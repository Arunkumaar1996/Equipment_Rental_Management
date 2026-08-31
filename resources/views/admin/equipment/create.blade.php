@extends('layouts.admin')

@section('title', 'Add New Equipment — AgriRent Pro')
@section('page_title', 'Add Equipment to Fleet')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-0">New Machinery Registration</h5>
            <p class="text-muted small mb-0">Configure specifications, operational rates, and assign to platform or partner owner</p>
        </div>
        <a href="{{ route('admin.equipment.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Fleet
        </a>
    </div>

    <form action="{{ route('admin.equipment.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Equipment Code</label>
                <input type="text" name="equipment_code" class="form-control" value="EQ-AG-{{ rand(1000, 9999) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Machine Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Sonalika Tiger DI 65 4WD Tractor" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Brand</label>
                <input type="text" name="brand" class="form-control" placeholder="e.g. Sonalika" required>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select Category</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Model Name / Number</label>
                <input type="text" name="model" class="form-control" placeholder="e.g. Tiger DI 65 HD">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">HP Power</label>
                <input type="number" name="hp_power" class="form-control" placeholder="65">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">Fuel Type</label>
                <select name="fuel_type" class="form-select" required>
                    <option value="Diesel">Diesel</option>
                    <option value="Petrol">Petrol</option>
                    <option value="Electric">Electric</option>
                    <option value="None">None (Implement)</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Manufacturing Year</label>
                <input type="number" name="manufacturing_year" class="form-control" value="{{ date('Y') }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Registration / Plate No</label>
                <input type="text" name="registration_number" class="form-control" placeholder="KA-XX-XX-XXXX">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Serial Number</label>
                <input type="text" name="serial_number" class="form-control" placeholder="Serial No">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Initial Meter Reading (hrs)</label>
                <input type="number" step="0.1" name="meter_reading" class="form-control" value="0.0">
            </div>

            <div class="col-12"><hr class="my-2"></div>
            <div class="col-12"><h6 class="fw-bold text-dark">Pricing Structure & Availability</h6></div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Daily Rate (₹/day)</label>
                <input type="number" name="daily_rate" class="form-control" placeholder="4800" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Hourly Rate (₹/hr)</label>
                <input type="number" name="hourly_rate" class="form-control" placeholder="850">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Security Deposit (₹)</label>
                <input type="number" name="security_deposit" class="form-control" value="10000">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Operator Charge (₹/day)</label>
                <input type="number" name="operator_daily_charge" class="form-control" value="800">
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Delivery Base Charge (₹)</label>
                <input type="number" name="delivery_base_charge" class="form-control" value="500">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Delivery Per KM (₹/km)</label>
                <input type="number" name="delivery_per_km_charge" class="form-control" value="25">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Status</label>
                <select name="status" class="form-select" required>
                    <option value="available" selected>Available</option>
                    <option value="reserved">Reserved</option>
                    <option value="maintenance">Under Maintenance</option>
                    <option value="unavailable">Unavailable</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Ownership</label>
                <select name="owner_type" class="form-select" required>
                    <option value="platform" selected>Platform Fleet</option>
                    <option value="customer_owned">Customer / Partner Owned</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Assigned Owner (if Partner Owned)</label>
                <select name="owner_id" class="form-select">
                    <option value="">None (Company Fleet)</option>
                    @foreach($owners as $owner)
                        <option value="{{ $owner->id }}">{{ $owner->name }} ({{ $owner->phone }})</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Current Base / Yard Location</label>
                <div class="input-group">
                    <input type="text" name="current_location_name" id="admin_yard_location" class="form-control" value="Mandya Agri Hub, Mandya, Karnataka" required>
                    <button type="button" class="btn btn-outline-secondary" onclick="openAdminYardMapPicker()">
                        <i class="fa-solid fa-map-location-dot text-success"></i> Pick Map
                    </button>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold text-muted">Primary Image URL</label>
                <input type="url" name="image_url" class="form-control" placeholder="https://images.unsplash.com/photo-...">
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold text-muted">Full Description & Technical Features</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Engine details, hydraulic capacity, power steering, implement compatibility..." required></textarea>
            </div>

            <div class="col-12 text-end mt-4">
                <button type="submit" class="btn btn-agri-primary px-4 py-2">
                    <i class="fa-solid fa-check me-1"></i> Save and Register Machine
                </button>
            </div>
        </div>
    </form>
</div>

@include('partials.map_picker_modal')
@endsection

@section('scripts')
<script>
    function openAdminYardMapPicker() {
        initMapPicker({
            depotLat: 12.5218,
            depotLng: 76.8951,
            initialLat: 12.5218,
            initialLng: 76.8951,
            showDepot: false,
            onConfirm: function(data) {
                $('#admin_yard_location').val(data.address);
            }
        });
    }
</script>
@endsection
