@extends('layouts.admin')

@section('title', 'Register Equipment — AgriRent Pro')
@section('page_title', 'Register New Equipment')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <h5 class="fw-bold mb-1 text-success"><i class="fa-solid fa-tractor me-2"></i> Register Agricultural Machinery</h5>
            <p class="text-muted small mb-4">List your tractor, combine harvester, drone, or implement to start earning rental income</p>

            <form action="{{ route('owner.equipment.store') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-muted">Machine Name & Model</label>
                        <input type="text" name="name" class="form-control" placeholder="e.g. Kubota MU4501 4WD Tractor" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Brand</label>
                        <input type="text" name="brand" class="form-control" placeholder="e.g. Kubota, John Deere" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Category</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Engine Power (HP)</label>
                        <input type="number" name="hp_power" class="form-control" placeholder="45">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold text-muted">Fuel Type</label>
                        <select name="fuel_type" class="form-select" required>
                            <option value="Diesel">Diesel</option>
                            <option value="Petrol">Petrol</option>
                            <option value="Electric">Electric</option>
                            <option value="None">None (Implement)</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Manufacturing Year</label>
                        <input type="number" name="manufacturing_year" class="form-control" value="{{ date('Y') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Registration / Plate No</label>
                        <input type="text" name="registration_number" class="form-control" placeholder="KA-XX-XX-XXXX">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Serial / Chassis Number</label>
                        <input type="text" name="serial_number" class="form-control" placeholder="Optional">
                    </div>

                    <div class="col-12"><hr class="my-2"></div>
                    <div class="col-12"><h6 class="fw-bold text-dark">Pricing & Location</h6></div>

                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Daily Rental Rate (₹/day)</label>
                        <input type="number" name="daily_rate" class="form-control" placeholder="4500" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Hourly Rate (₹/hr)</label>
                        <input type="number" name="hourly_rate" class="form-control" placeholder="700">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Security Deposit (₹)</label>
                        <input type="number" name="security_deposit" class="form-control" value="5000">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Current Parking / Yard Location</label>
                        <div class="input-group">
                            <input type="text" name="current_location_name" id="owner_location_name" class="form-control" placeholder="e.g. Mandya Agri Yard, Karnataka" required>
                            <button type="button" class="btn btn-outline-secondary" onclick="openOwnerYardMapPicker()">
                                <i class="fa-solid fa-map-location-dot text-success"></i> Pick Map
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Ownership Listing Type</label>
                        <select name="ownership_type" class="form-select" required>
                            <option value="rental">Rental Only (Available to all farmers)</option>
                            <option value="both">Both (Own use + rent when idle)</option>
                            <option value="private">Private (For internal fleet tracking)</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold text-muted">Image URL (Direct image link or leave blank for default)</label>
                        <input type="url" name="image_url" class="form-control" placeholder="https://images.unsplash.com/...">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-semibold text-muted">Equipment Description & Condition</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Mention key attachments, condition, tyre health, hydraulic capability..." required></textarea>
                    </div>

                    <div class="col-12 text-end mt-4">
                        <button type="submit" class="btn btn-agri-primary px-4 py-2">
                            <i class="fa-solid fa-check me-1"></i> Register & List Equipment
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@include('partials.map_picker_modal')
@endsection

@section('scripts')
<script>
    function openOwnerYardMapPicker() {
        initMapPicker({
            depotLat: 12.5218,
            depotLng: 76.8951,
            initialLat: 12.5218,
            initialLng: 76.8951,
            showDepot: false,
            onConfirm: function(data) {
                $('#owner_location_name').val(data.address);
            }
        });
    }
</script>
@endsection
