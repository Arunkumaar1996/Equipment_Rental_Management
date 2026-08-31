@extends('layouts.admin')

@section('title', 'Phone / Call Booking — AgriRent Pro')
@section('page_title', 'Create Booking From Phone Call / Walk-In')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
            <div class="d-flex align-items-center gap-3 mb-4 border-bottom pb-3">
                <div class="rounded-circle bg-warning bg-opacity-20 text-warning p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                    <i class="fa-solid fa-phone-volume fs-4 text-warning"></i>
                </div>
                <div>
                    <h5 class="fw-bold mb-0 text-dark">Take Order on Call</h5>
                    <p class="text-muted small mb-0">Create instant booking for farmers calling by phone or walk-in customers</p>
                </div>
            </div>

            <form action="{{ route('admin.call_booking.store') }}" method="POST">
                @csrf

                <!-- Step 1: Customer Selection -->
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase mb-2">Customer Identification</label>
                    <div class="btn-group w-100 mb-3" role="group">
                        <input type="radio" class="btn-check" name="customer_selection_type" id="typeExisting" value="existing" checked onclick="toggleCustomerFields('existing')">
                        <label class="btn btn-outline-success py-2 fw-semibold" for="typeExisting">
                            <i class="fa-solid fa-users me-1"></i> Existing Registered Farmer
                        </label>

                        <input type="radio" class="btn-check" name="customer_selection_type" id="typeNew" value="new" onclick="toggleCustomerFields('new')">
                        <label class="btn btn-outline-success py-2 fw-semibold" for="typeNew">
                            <i class="fa-solid fa-user-plus me-1"></i> Quick New Customer Onboarding
                        </label>
                    </div>

                    <!-- Existing Customer Selector -->
                    <div id="existingCustomerSection">
                        <label class="form-label small fw-semibold text-muted">Select Farmer / Customer</label>
                        <select name="customer_id" class="form-select">
                            <option value="">Choose Customer...</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }}) — {{ $c->village ?? 'Farm' }}, {{ $c->district }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- New Customer Quick Inputs -->
                    <div id="newCustomerSection" class="p-3 bg-light rounded-3 d-none">
                        <h6 class="fw-bold text-dark mb-3">New Farmer Details</h6>
                        <div class="row g-2">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Farmer / Customer Name</label>
                                <input type="text" name="new_customer_name" class="form-control form-control-sm" placeholder="e.g. Suresh Gowda">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Mobile Phone Number</label>
                                <input type="text" name="new_customer_phone" class="form-control form-control-sm" placeholder="+91 98XXXXXXXX">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Village / Town</label>
                                <input type="text" name="new_customer_village" class="form-control form-control-sm" placeholder="e.g. Maddur">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">District</label>
                                <input type="text" name="new_customer_district" class="form-control form-control-sm" value="Mandya">
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Step 2: Equipment & Schedule -->
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-tractor text-success me-2"></i> Equipment & Rental Schedule</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Choose Available Equipment</label>
                        <select name="equipment_id" class="form-select" required>
                            <option value="">Select Equipment...</option>
                            @foreach($equipmentList as $eq)
                                <option value="{{ $eq->id }}">{{ $eq->name }} ({{ $eq->equipment_code }}) — ₹{{ number_format($eq->pricing->daily_rate ?? 0) }}/day</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-muted">Call Reference / Source Notes</label>
                        <input type="text" name="call_reference" class="form-control" value="Phone Call by Farmer" placeholder="e.g. Inbound Helpline Call">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Rental Start Date</label>
                        <input type="date" name="rental_start_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Rental End Date</label>
                        <input type="date" name="rental_end_date" class="form-control" value="{{ date('Y-m-d', strtotime('+2 days')) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Billing Plan</label>
                        <select name="rental_duration_type" class="form-select">
                            <option value="daily" selected>Daily Plan</option>
                            <option value="half_day">Half Day</option>
                            <option value="hourly">Hourly Billing</option>
                            <option value="weekly">Weekly Plan</option>
                            <option value="monthly">Monthly Season</option>
                        </select>
                    </div>
                </div>

                <!-- Step 3: Location & Addons -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-location-dot text-danger me-2"></i> Delivery Location & Add-ons</h6>
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="openCallBookingMapPicker()">
                        <i class="fa-solid fa-map-location-dot me-1"></i> Pick on Map
                    </button>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold text-muted">Farm Delivery Address</label>
                        <div class="input-group">
                            <input type="text" name="delivery_address" id="call_delivery_address" class="form-control" placeholder="Village farm landmark address" required>
                            <button type="button" class="btn btn-outline-secondary" onclick="openCallBookingMapPicker()">
                                <i class="fa-solid fa-crosshairs text-success"></i> Map
                            </button>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold text-muted">Approx Distance (KM)</label>
                        <input type="number" name="delivery_distance_km" id="call_delivery_km" class="form-control" value="10" min="0">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="include_operator" value="1" id="opSwitch">
                            <label class="form-check-label fw-bold text-dark" for="opSwitch">Assign Certified Company Driver / Operator</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold text-muted">Call Notes / Instructions</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Farmer requested urgent morning delivery before 8 AM..."></textarea>
                    </div>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-agri-primary py-3 fs-6">
                        <i class="fa-solid fa-check me-2"></i> Create & Confirm Phone Booking
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@include('partials.map_picker_modal')
@endsection

@section('scripts')
<script>
    function openCallBookingMapPicker() {
        initMapPicker({
            depotLat: 12.5218,
            depotLng: 76.8951,
            initialLat: 12.5218,
            initialLng: 76.8951,
            showDepot: true,
            onConfirm: function(data) {
                $('#call_delivery_address').val(data.address);
                $('#call_delivery_km').val(data.distanceKm);
            }
        });
    }
</script>
@endsection

@section('scripts')
<script>
    function toggleCustomerFields(type) {
        if (type === 'new') {
            $('#existingCustomerSection').addClass('d-none');
            $('#newCustomerSection').removeClass('d-none');
        } else {
            $('#existingCustomerSection').removeClass('d-none');
            $('#newCustomerSection').addClass('d-none');
        }
    }
</script>
@endsection
