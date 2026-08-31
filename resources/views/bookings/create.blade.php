@extends('layouts.app')

@section('title', 'Book ' . $equipment->name . ' — AgriRent Pro')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                <div class="card-header bg-success text-white py-3 border-0" style="background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
                    <h5 class="fw-bold mb-0">
                        @if($equipment->is_drone)
                            <i class="fa-solid fa-helicopter me-2 text-warning"></i> Confirm Precision Drone Spraying Order
                        @else
                            <i class="fa-solid fa-calendar-plus me-2 text-warning"></i> Confirm Equipment Booking Request
                        @endif
                    </h5>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form action="{{ route('bookings.store') }}" method="POST" id="bookingForm">
                        @csrf
                        <input type="hidden" name="equipment_id" value="{{ $equipment->id }}">
                        <input type="hidden" name="is_drone_spraying" value="{{ $equipment->is_drone ? 1 : 0 }}">

                        <!-- Machine Summary Card -->
                        <div class="p-3 bg-light rounded-3 d-flex align-items-center gap-3 mb-4">
                            <img src="{{ $equipment->image_url }}" alt="{{ $equipment->name }}" class="rounded-3" style="width: 80px; height: 60px; object-fit: cover;">
                            <div>
                                <h6 class="fw-bold text-dark mb-0">{{ $equipment->name }}</h6>
                                <div class="small text-muted">{{ $equipment->brand }} • {{ $equipment->hp_power ? $equipment->hp_power . ' HP' : 'Drone' }} • {{ $equipment->fuel_type }}</div>
                                @if($equipment->is_drone && $equipment->pricing && $equipment->pricing->per_acre_rate)
                                    <div class="small text-success fw-semibold">Rate: ₹{{ number_format($equipment->pricing->per_acre_rate) }}/acre | ₹{{ number_format($equipment->pricing->daily_rate ?? 0) }}/day</div>
                                @else
                                    <div class="small text-success fw-semibold">Base Rate: ₹{{ number_format($equipment->pricing->daily_rate ?? 0) }}/day</div>
                                @endif
                            </div>
                        </div>

                        <!-- 1. Dates & Duration -->
                        <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-calendar text-success me-2"></i> 1. Rental / Flight Schedule</h6>
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Service Start Date</label>
                                <input type="date" name="rental_start_date" id="start_date" class="form-control" value="{{ old('rental_start_date', $prefill['start_date']) }}" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Service End Date</label>
                                <input type="date" name="rental_end_date" id="end_date" class="form-control" value="{{ old('rental_end_date', $prefill['end_date']) }}" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Billing Plan</label>
                                <select name="rental_duration_type" id="duration_type" class="form-select">
                                    @if($equipment->is_drone)
                                        <option value="acre" {{ $prefill['duration_type'] === 'acre' ? 'selected' : '' }}>Per-Acre Precision Spraying</option>
                                        <option value="daily" {{ $prefill['duration_type'] === 'daily' ? 'selected' : '' }}>Full Day Drone Hire (8 Hours)</option>
                                        <option value="hourly" {{ $prefill['duration_type'] === 'hourly' ? 'selected' : '' }}>Hourly Plan</option>
                                    @else
                                        <option value="daily" {{ $prefill['duration_type'] === 'daily' ? 'selected' : '' }}>Daily Plan</option>
                                        <option value="half_day" {{ $prefill['duration_type'] === 'half_day' ? 'selected' : '' }}>Half Day (4-5 hrs)</option>
                                        <option value="hourly" {{ $prefill['duration_type'] === 'hourly' ? 'selected' : '' }}>Hourly Plan</option>
                                        <option value="weekly" {{ $prefill['duration_type'] === 'weekly' ? 'selected' : '' }}>Weekly Pass</option>
                                        <option value="monthly" {{ $prefill['duration_type'] === 'monthly' ? 'selected' : '' }}>Monthly Season</option>
                                    @endif
                                </select>
                            </div>
                        </div>

                        <!-- Drone Specific Options (Crop, Acreage, Chemical) -->
                        @if($equipment->is_drone)
                            <div class="card p-3 border-success border-opacity-25 bg-light-green mb-4">
                                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-seedling text-success me-2"></i> Drone Spraying & Field Parameters</h6>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold text-muted">Target Farm Acreage (Acres)</label>
                                        <input type="number" name="field_acreage" id="field_acreage" class="form-control fw-bold text-success" value="{{ old('field_acreage', $prefill['field_acreage']) }}" min="1" max="500" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold text-muted">Target Crop</label>
                                        <select name="crop_type" class="form-select" required>
                                            <option value="Paddy" {{ $prefill['crop_type'] === 'Paddy' ? 'selected' : '' }}>Paddy (Rice)</option>
                                            <option value="Sugarcane" {{ $prefill['crop_type'] === 'Sugarcane' ? 'selected' : '' }}>Sugarcane</option>
                                            <option value="Cotton" {{ $prefill['crop_type'] === 'Cotton' ? 'selected' : '' }}>Cotton</option>
                                            <option value="Maize" {{ $prefill['crop_type'] === 'Maize' ? 'selected' : '' }}>Maize / Corn</option>
                                            <option value="Wheat" {{ $prefill['crop_type'] === 'Wheat' ? 'selected' : '' }}>Wheat</option>
                                            <option value="Chilli" {{ $prefill['crop_type'] === 'Chilli' ? 'selected' : '' }}>Chilli / Vegetables</option>
                                            <option value="Arecanut" {{ $prefill['crop_type'] === 'Arecanut' ? 'selected' : '' }}>Arecanut Plantation</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small fw-semibold text-muted">Chemical / Fertilizer Solution</label>
                                        <input type="text" name="spray_chemical_type" class="form-control" value="{{ old('spray_chemical_type', $prefill['spray_chemical_type']) }}" placeholder="e.g. Nano Urea / Bio-Pesticide">
                                    </div>
                                    <div class="col-12">
                                        <div class="form-check form-switch mt-1">
                                            <input class="form-check-input" type="checkbox" name="include_pilot" value="1" id="pilotCheck" checked>
                                            <label class="form-check-label fw-bold text-dark" for="pilotCheck">
                                                Assign Certified DGCA Drone Pilot (+₹{{ number_format($equipment->pricing->pilot_charge_per_acre ?? 50) }}/acre)
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- 2. Delivery & Field Address with Map Picker -->
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark mb-0"><i class="fa-solid fa-location-dot text-danger me-2"></i> 2. Delivery & Farm Location</h6>
                            <button type="button" class="btn btn-sm btn-outline-success" onclick="openBookingMapPicker()">
                                <i class="fa-solid fa-map-location-dot me-1"></i> Choose Location on Map
                            </button>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label small fw-semibold text-muted">Farm Gate / Delivery Address</label>
                                <div class="input-group">
                                    <input type="text" name="delivery_address" id="delivery_address" class="form-control" value="{{ old('delivery_address', Auth::user()->address ?? 'Green Valley Farm, Village Main Road') }}" required placeholder="Complete farm delivery address">
                                    <button type="button" class="btn btn-outline-secondary" onclick="openBookingMapPicker()">
                                        <i class="fa-solid fa-crosshairs text-success"></i> Map
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Distance from Depot (KM)</label>
                                <input type="number" name="delivery_distance_km" id="delivery_distance_km" class="form-control" value="{{ request('delivery_distance_km', 10) }}" min="0">
                            </div>
                        </div>

                        <!-- 3. Certified Operator Option (Non-Drone) -->
                        @if(!$equipment->is_drone && $equipment->pricing && $equipment->pricing->operator_daily_charge > 0)
                            <div class="card p-3 border-success border-opacity-25 bg-light-green mb-4">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="include_operator" value="1" id="operatorCheck" {{ $prefill['include_operator'] ? 'checked' : '' }}>
                                    <label class="form-check-label fw-bold text-dark" for="operatorCheck">
                                        Assign Certified Operator (+₹{{ number_format($equipment->pricing->operator_daily_charge) }}/day)
                                    </label>
                                </div>
                                <div class="small text-muted ms-4">Includes experienced driver with safety insurance and expert implement handling.</div>
                            </div>
                        @endif

                        <div class="mb-4">
                            <label class="form-label small fw-semibold text-muted">Special Instructions / Soil & Crop Notes</label>
                            <textarea name="notes" class="form-control" rows="2" placeholder="e.g. Early morning 6 AM spraying preferred, water source available on-site..."></textarea>
                        </div>

                        <!-- 4. Estimated Summary Box -->
                        <div class="p-3 bg-light rounded-3 mb-4">
                            <div class="fw-bold mb-2 text-dark">Price Summary Preview:</div>
                            <div class="row text-center g-2">
                                <div class="col-3">
                                    <div class="small text-muted">Base Charge</div>
                                    <div class="fw-bold text-dark" id="summaryRent">₹0</div>
                                </div>
                                <div class="col-3">
                                    <div class="small text-muted">Logistics</div>
                                    <div class="fw-bold text-dark" id="summaryDelivery">₹0</div>
                                </div>
                                <div class="col-3">
                                    <div class="small text-muted">Deposit</div>
                                    <div class="fw-bold text-success" id="summaryDeposit">₹0</div>
                                </div>
                                <div class="col-3">
                                    <div class="small text-muted">Grand Total</div>
                                    <div class="fw-extrabold text-success" id="summaryGrandTotal">₹0</div>
                                </div>
                            </div>
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" id="termsCheck" required checked>
                            <label class="form-check-label small text-muted" for="termsCheck">
                                I agree to the <a href="#" class="text-success">Rental Agreement Terms</a>, deposit refund policy, and return inspection protocols.
                            </label>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-agri-primary py-3 fs-6">
                                <i class="fa-solid fa-paper-plane me-2"></i> Submit Booking Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.map_picker_modal')
@endsection

@section('scripts')
<script>
    function openBookingMapPicker() {
        initMapPicker({
            depotLat: {{ $equipment->latitude ?? 12.5218 }},
            depotLng: {{ $equipment->longitude ?? 76.8951 }},
            initialLat: {{ $equipment->latitude ?? 12.5218 }},
            initialLng: {{ $equipment->longitude ?? 76.8951 }},
            showDepot: true,
            onConfirm: function(data) {
                $('#delivery_address').val(data.address);
                $('#delivery_distance_km').val(data.distanceKm);
                updateBookingSummary();
            }
        });
    }

    function updateBookingSummary() {
        const payload = {
            _token: '{{ csrf_token() }}',
            start_date: $('#start_date').val(),
            end_date: $('#end_date').val(),
            duration_type: $('#duration_type').val(),
            delivery_distance_km: $('#delivery_distance_km').val(),
            include_operator: $('#operatorCheck').is(':checked') ? 1 : 0,
            include_pilot: $('#pilotCheck').is(':checked') ? 1 : 0,
            field_acreage: $('#field_acreage').val() || 0
        };

        $.ajax({
            url: '{{ route('equipment.calculate-price', $equipment->id) }}',
            type: 'POST',
            data: payload,
            dataType: 'json',
            success: function(res) {
                if (res.success) {
                    const d = res.data;
                    $('#summaryRent').text('₹' + Number(d.base_rental_amount).toLocaleString());
                    $('#summaryDelivery').text('₹' + Number(d.delivery_charge + d.pickup_charge).toLocaleString());
                    $('#summaryDeposit').text('₹' + Number(d.security_deposit).toLocaleString());
                    $('#summaryGrandTotal').text('₹' + Number(d.total_amount).toLocaleString());
                }
            }
        });
    }

    $(document).ready(function() {
        updateBookingSummary();
        $('#start_date, #end_date, #duration_type, #delivery_distance_km, #operatorCheck, #pilotCheck, #field_acreage').on('change input', updateBookingSummary);
    });
</script>
@endsection
