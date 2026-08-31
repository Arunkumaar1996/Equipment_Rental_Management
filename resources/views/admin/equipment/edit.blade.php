@extends('layouts.admin')

@section('title', 'Edit ' . $equipment->name . ' — AgriRent Pro')
@section('page_title', 'Edit Equipment: ' . $equipment->name)

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-0">Edit Equipment Information</h5>
            <p class="text-muted small mb-0">Update equipment code {{ $equipment->equipment_code }}</p>
        </div>
        <a href="{{ route('admin.equipment.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Back to Fleet
        </a>
    </div>

    <form action="{{ route('admin.equipment.update', $equipment->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Equipment Code</label>
                <input type="text" name="equipment_code" class="form-control" value="{{ old('equipment_code', $equipment->equipment_code) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Machine Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $equipment->name) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Brand</label>
                <input type="text" name="brand" class="form-control" value="{{ old('brand', $equipment->brand) }}" required>
            </div>

            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Category</label>
                <select name="category_id" class="form-select" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $equipment->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Model</label>
                <input type="text" name="model" class="form-control" value="{{ old('model', $equipment->model) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">HP Power</label>
                <input type="number" name="hp_power" class="form-control" value="{{ old('hp_power', $equipment->hp_power) }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold text-muted">Fuel Type</label>
                <select name="fuel_type" class="form-select" required>
                    <option value="Diesel" {{ $equipment->fuel_type === 'Diesel' ? 'selected' : '' }}>Diesel</option>
                    <option value="Petrol" {{ $equipment->fuel_type === 'Petrol' ? 'selected' : '' }}>Petrol</option>
                    <option value="Electric" {{ $equipment->fuel_type === 'Electric' ? 'selected' : '' }}>Electric</option>
                    <option value="None" {{ $equipment->fuel_type === 'None' ? 'selected' : '' }}>None (Implement)</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Manufacturing Year</label>
                <input type="number" name="manufacturing_year" class="form-control" value="{{ old('manufacturing_year', $equipment->manufacturing_year) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Registration Number</label>
                <input type="text" name="registration_number" class="form-control" value="{{ old('registration_number', $equipment->registration_number) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Serial Number</label>
                <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number', $equipment->serial_number) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Status</label>
                <select name="status" class="form-select" required>
                    <option value="available" {{ $equipment->status === 'available' ? 'selected' : '' }}>Available</option>
                    <option value="on_rent" {{ $equipment->status === 'on_rent' ? 'selected' : '' }}>On Rent</option>
                    <option value="maintenance" {{ $equipment->status === 'maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                    <option value="service" {{ $equipment->status === 'service' ? 'selected' : '' }}>In Service</option>
                    <option value="reserved" {{ $equipment->status === 'reserved' ? 'selected' : '' }}>Reserved</option>
                    <option value="damaged" {{ $equipment->status === 'damaged' ? 'selected' : '' }}>Damaged</option>
                    <option value="unavailable" {{ $equipment->status === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                </select>
            </div>

            <div class="col-12"><hr class="my-2"></div>
            <div class="col-12"><h6 class="fw-bold text-dark">Pricing Rules</h6></div>

            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Daily Rate (₹/day)</label>
                <input type="number" name="daily_rate" class="form-control" value="{{ old('daily_rate', $equipment->pricing->daily_rate ?? 0) }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Hourly Rate (₹/hr)</label>
                <input type="number" name="hourly_rate" class="form-control" value="{{ old('hourly_rate', $equipment->pricing->hourly_rate ?? 0) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Security Deposit (₹)</label>
                <input type="number" name="security_deposit" class="form-control" value="{{ old('security_deposit', $equipment->pricing->security_deposit ?? 0) }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold text-muted">Operator Charge (₹/day)</label>
                <input type="number" name="operator_daily_charge" class="form-control" value="{{ old('operator_daily_charge', $equipment->pricing->operator_daily_charge ?? 0) }}">
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Current Location</label>
                <div class="input-group">
                    <input type="text" name="current_location_name" id="admin_edit_yard_location" class="form-control" value="{{ old('current_location_name', $equipment->current_location_name) }}" required>
                    <button type="button" class="btn btn-outline-secondary" onclick="openAdminEditYardMapPicker()">
                        <i class="fa-solid fa-map-location-dot text-success"></i> Pick Map
                    </button>
                </div>
            </div>
            <div class="col-md-3 d-flex align-items-center mt-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="featCheck" {{ $equipment->is_featured ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold text-dark" for="featCheck">Featured on Home</label>
                </div>
            </div>
            <div class="col-md-3 d-flex align-items-center mt-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="is_verified" value="1" id="verCheck" {{ $equipment->is_verified ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold text-dark" for="verCheck">Verified Fleet Item</label>
                </div>
            </div>

            <div class="col-12">
                <label class="form-label small fw-semibold text-muted">Description</label>
                <textarea name="description" class="form-control" rows="3" required>{{ old('description', $equipment->description) }}</textarea>
            </div>

            <div class="col-12 text-end mt-4">
                <button type="submit" class="btn btn-agri-primary px-4 py-2">
                    <i class="fa-solid fa-floppy-disk me-1"></i> Update Equipment
                </button>
            </div>
        </div>
    </form>
</div>

@include('partials.map_picker_modal')
@endsection

@section('scripts')
<script>
    function openAdminEditYardMapPicker() {
        initMapPicker({
            depotLat: {{ $equipment->latitude ?? 12.5218 }},
            depotLng: {{ $equipment->longitude ?? 76.8951 }},
            initialLat: {{ $equipment->latitude ?? 12.5218 }},
            initialLng: {{ $equipment->longitude ?? 76.8951 }},
            showDepot: false,
            onConfirm: function(data) {
                $('#admin_edit_yard_location').val(data.address);
            }
        });
    }
</script>
@endsection
