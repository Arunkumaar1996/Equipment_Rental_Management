@extends('layouts.app')

@section('title', $equipment->name . ' — Rental & Specs — AgriRent Pro')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success text-decoration-none">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('equipment.index') }}" class="text-success text-decoration-none">Machinery</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $equipment->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Left: Image Gallery & Details -->
        <div class="col-lg-7">
            <!-- Main Featured Image -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-3 bg-white">
                <div style="height: 380px; position: relative;">
                    <img id="mainGalleryImage" src="{{ $equipment->image_url }}" alt="{{ $equipment->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                    <span class="card-badge status-{{ $equipment->status }} fs-6">{{ str_replace('_', ' ', $equipment->status) }}</span>
                    @if($equipment->is_drone)
                        <span class="badge bg-warning text-dark position-absolute top-0 start-0 m-3 fs-6 fw-bold shadow">
                            <i class="fa-solid fa-helicopter me-1"></i> Precision Spraying Drone
                        </span>
                    @endif
                </div>
            </div>

            <!-- Title & Quick Header -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        <span class="badge bg-light-green text-success fw-bold px-2 py-1 mb-2 border border-success border-opacity-25">
                            {{ $equipment->category->name ?? 'Agricultural Fleet' }}
                        </span>
                        <h3 class="fw-extrabold text-dark mb-1">{{ $equipment->name }}</h3>
                        <p class="text-muted small mb-0"><i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $equipment->current_location_name }}</p>
                    </div>
                    <div class="text-end">
                        <div class="text-warning fs-5 fw-bold">
                            <i class="fa-solid fa-star"></i> {{ number_format($equipment->rating_avg, 1) }}
                        </div>
                        <span class="text-muted small">({{ $equipment->rating_count }} Verified Reviews)</span>
                    </div>
                </div>

                <hr class="my-3">

                <!-- Drone Spraying Specs Matrix (If Drone) -->
                @if($equipment->is_drone)
                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-satellite-dish text-success me-2"></i> Drone Spraying & Flight Parameters</h5>
                            <span class="badge bg-success">DGCA Certified</span>
                        </div>
                        <div class="row g-3">
                            <div class="col-6 col-md-4">
                                <div class="p-3 bg-light rounded-3 border-start border-3 border-success">
                                    <div class="small text-muted">Spray Tank Capacity</div>
                                    <div class="fw-bold text-success fs-6">{{ $equipment->spray_tank_capacity_liters ?? 40 }} Liters Payload</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="p-3 bg-light rounded-3 border-start border-3 border-success">
                                    <div class="small text-muted">Spray Swath Width</div>
                                    <div class="fw-bold text-dark fs-6">{{ $equipment->spray_width_meters ?? 11 }} Meters</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-4">
                                <div class="p-3 bg-light rounded-3 border-start border-3 border-success">
                                    <div class="small text-muted">Coverage Speed</div>
                                    <div class="fw-bold text-dark fs-6">{{ $equipment->spray_rate_acres_per_hour ?? 40 }} Acres / Hour</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-6">
                                <div class="p-3 bg-light rounded-3">
                                    <div class="small text-muted">Spray Nozzle System</div>
                                    <div class="fw-bold text-dark">{{ $equipment->nozzle_type ?? 'Dual Atomized Centrifugal (50-500 μm)' }}</div>
                                </div>
                            </div>
                            <div class="col-6 col-md-6">
                                <div class="p-3 bg-light rounded-3">
                                    <div class="small text-muted">Radar & Obstacle Avoidance</div>
                                    <div class="fw-bold text-success"><i class="fa-solid fa-shield-halved me-1"></i> Active Phased Array 360° Radar</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- General Specifications Matrix -->
                <h5 class="fw-bold mb-3 text-dark">Technical Specifications</h5>
                <div class="row g-3">
                    <div class="col-6 col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <div class="small text-muted">Brand & Model</div>
                            <div class="fw-bold text-dark">{{ $equipment->brand }} {{ $equipment->model }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <div class="small text-muted">Power Source</div>
                            <div class="fw-bold text-success">{{ $equipment->hp_power ? $equipment->hp_power . ' HP' : 'Electric Smart Battery' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <div class="small text-muted">Fuel / Power Type</div>
                            <div class="fw-bold text-dark">{{ $equipment->fuel_type }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <div class="small text-muted">Working Capacity</div>
                            <div class="fw-bold text-dark">{{ $equipment->capacity ?? 'Standard' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <div class="small text-muted">Meter Reading</div>
                            <div class="fw-bold text-dark">{{ number_format($equipment->meter_reading, 1) }} Hours</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="p-3 bg-light rounded-3">
                            <div class="small text-muted">Manufacturing Year</div>
                            <div class="fw-bold text-dark">{{ $equipment->manufacturing_year }}</div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <h5 class="fw-bold mt-4 mb-2 text-dark">Machinery Description</h5>
                <p class="text-secondary" style="line-height: 1.7;">
                    {{ $equipment->description }}
                </p>

                <!-- Ownership & Verification Badge -->
                <div class="p-3 rounded-3 border bg-light-green mt-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-3">
                        <div class="rounded-circle bg-success text-white p-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px;">
                            <i class="fa-solid fa-shield-halved fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Verified Agricultural Fleet Item</div>
                            <div class="small text-muted">Inspected, serviced, and insured with GPS tracking enabled</div>
                        </div>
                    </div>
                    @if($equipment->owner)
                        <div class="text-end d-none d-sm-block">
                            <div class="small text-muted">Listed by Partner</div>
                            <div class="fw-bold text-success">{{ $equipment->owner->name }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Weather Advisory & Subsidy Cards (If Drone) -->
            @if($equipment->is_drone)
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white border-start border-4 border-success">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-cloud-sun text-warning me-2"></i> Live Weather & Safe Flight Advisory</h5>
                        <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i> Flight Safe</span>
                    </div>
                    <div class="row g-2 text-center mb-3">
                        <div class="col-3">
                            <div class="p-2 bg-light rounded">
                                <div class="small text-muted">Wind Speed</div>
                                <div class="fw-bold text-dark">6.4 km/h</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light rounded">
                                <div class="small text-muted">Humidity</div>
                                <div class="fw-bold text-dark">68%</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light rounded">
                                <div class="small text-muted">Temperature</div>
                                <div class="fw-bold text-dark">27 °C</div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="p-2 bg-light rounded">
                                <div class="small text-muted">Precipitation</div>
                                <div class="fw-bold text-success">0%</div>
                            </div>
                        </div>
                    </div>
                    <p class="small text-muted mb-0">
                        <i class="fa-solid fa-shield-heart text-success me-1"></i> Low wind velocity allows maximum droplet retention on paddy, sugarcane, and cotton foliage without spray drift.
                    </p>
                </div>
            @endif

            <!-- Customer Reviews -->
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-dark">Farmer Reviews & Ratings</h5>
                    <span class="badge bg-warning text-dark"><i class="fa-solid fa-star me-1"></i> {{ number_format($equipment->rating_avg, 1) }} / 5.0</span>
                </div>

                @forelse($equipment->reviews as $rev)
                    <div class="border-bottom py-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">{{ $rev->customer->name ?? 'Verified Farmer' }}</span>
                            <div class="text-warning small">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star {{ $i <= $rev->rating ? '' : 'text-muted opacity-25' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <h6 class="fw-semibold text-success mb-1 small">{{ $rev->review_title }}</h6>
                        <p class="text-secondary small mb-0">{{ $rev->review_text }}</p>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No reviews yet. Be the first farmer to rent and review this machine!</p>
                @endforelse
            </div>
        </div>

        <!-- Right: Interactive Live Pricing Calculator Widget & Direct Booking -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top bg-white" style="top: 85px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="text-muted small">
                            @if($equipment->is_drone && $equipment->pricing && $equipment->pricing->per_acre_rate)
                                Drone Spraying Rate
                            @else
                                Rental Starting From
                            @endif
                        </div>
                        <div class="price-tag fs-3 text-success">
                            @if($equipment->is_drone && $equipment->pricing && $equipment->pricing->per_acre_rate)
                                ₹{{ number_format($equipment->pricing->per_acre_rate) }}
                                <span class="fs-6 text-muted">/ acre</span>
                            @else
                                ₹{{ number_format($equipment->pricing->daily_rate ?? 0) }}
                                <span class="fs-6 text-muted">/ day</span>
                            @endif
                        </div>
                    </div>
                    <span class="badge bg-light text-success border border-success py-2 px-3 fw-bold">
                        <i class="fa-solid fa-bolt text-warning me-1"></i> Instant Booking
                    </span>
                </div>

                <hr class="my-3">

                <!-- Interactive Pricing Form -->
                <h6 class="fw-bold text-dark mb-3"><i class="fa-solid fa-calculator text-success me-2"></i> Instant Price Calculator</h6>

                <form id="calculatorForm">
                    <!-- Dates -->
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">Start Date</label>
                            <input type="date" id="calcStartDate" class="form-control form-control-sm" value="{{ date('Y-m-d', strtotime('+1 day')) }}" min="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-bold text-muted">End Date</label>
                            <input type="date" id="calcEndDate" class="form-control form-control-sm" value="{{ date('Y-m-d', strtotime('+1 day')) }}" min="{{ date('Y-m-d') }}">
                        </div>
                    </div>

                    <!-- Billing Plan -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Rental / Spraying Plan</label>
                        <select id="calcDurationType" class="form-select form-select-sm">
                            @if($equipment->is_drone)
                                <option value="acre" selected>Per-Acre Precision Spraying (₹{{ number_format($equipment->pricing->per_acre_rate ?? 450) }}/acre)</option>
                                <option value="daily">Full Day Drone Hire (8 Hours)</option>
                                <option value="hourly">Hourly Billing</option>
                            @else
                                <option value="daily" selected>Daily Rate (8-10 Hours/day)</option>
                                <option value="half_day">Half Day (4-5 Hours)</option>
                                <option value="hourly">Hourly Billing</option>
                                <option value="weekly">Weekly Plan (Discounted)</option>
                                <option value="monthly">Monthly Season Pass</option>
                            @endif
                        </select>
                    </div>

                    <!-- Acreage Selector (Visible when Drone or Acre selected) -->
                    <div class="mb-3 {{ $equipment->is_drone ? '' : 'd-none' }}" id="acreageSection">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-bold text-muted mb-0">Total Farm Acreage to Spray</label>
                            <span class="badge bg-success fw-bold fs-6"><span id="acreDisplay">15</span> Acres</span>
                        </div>
                        <input type="range" class="form-range" id="calcAcreSlider" min="1" max="100" step="1" value="15" oninput="$('#calcFieldAcreage').val(this.value); $('#acreDisplay').text(this.value); triggerPriceCalc();">
                        <input type="number" id="calcFieldAcreage" class="form-control form-control-sm mt-1" value="15" min="1" max="500" placeholder="Enter custom acres" oninput="$('#calcAcreSlider').val(this.value); $('#acreDisplay').text(this.value); triggerPriceCalc();">
                    </div>

                    <!-- Crop Type Selector (If Drone) -->
                    @if($equipment->is_drone)
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">Target Crop</label>
                                <select id="calcCropType" class="form-select form-select-sm">
                                    <option value="Paddy">Paddy (Rice)</option>
                                    <option value="Sugarcane">Sugarcane</option>
                                    <option value="Cotton">Cotton</option>
                                    <option value="Maize">Maize / Corn</option>
                                    <option value="Wheat">Wheat</option>
                                    <option value="Chilli">Chilli / Vegetable</option>
                                    <option value="Arecanut">Arecanut / Coconut</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold text-muted">Chemical / Liquid</label>
                                <select id="calcChemicalType" class="form-select form-select-sm">
                                    <option value="Nano Urea">Nano Urea Liquid</option>
                                    <option value="Bio-Pesticide">Bio-Pesticide</option>
                                    <option value="Fungicide">Fungicide</option>
                                    <option value="Micronutrient">Micronutrient Mix</option>
                                </select>
                            </div>
                        </div>
                    @endif

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label small fw-bold text-muted mb-0">Delivery Distance to Farm (KM)</label>
                            <button type="button" class="btn btn-link text-success p-0 text-decoration-none small fw-bold" onclick="openMapForPricing()">
                                <i class="fa-solid fa-map-location-dot me-1"></i> Pick on Map
                            </button>
                        </div>
                        <div class="input-group input-group-sm">
                            <input type="number" id="calcDeliveryKm" class="form-control" value="10" min="0">
                            <button type="button" class="btn btn-outline-success" onclick="openMapForPricing()">
                                <i class="fa-solid fa-location-crosshairs me-1"></i> Pinpoint Farm
                            </button>
                        </div>
                    </div>

                    @if($equipment->is_drone)
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="calcPilot" checked>
                            <label class="form-check-label small fw-semibold text-dark" for="calcPilot">
                                Assign Certified DGCA Drone Pilot (+₹{{ number_format($equipment->pricing->pilot_charge_per_acre ?? 50) }}/acre)
                            </label>
                        </div>
                    @elseif($equipment->pricing && $equipment->pricing->operator_daily_charge > 0)
                        <div class="form-check form-switch mb-3">
                            <input class="form-check-input" type="checkbox" id="calcOperator">
                            <label class="form-check-label small fw-semibold text-dark" for="calcOperator">
                                Include Certified Driver / Operator (+₹{{ number_format($equipment->pricing->operator_daily_charge) }}/day)
                            </label>
                        </div>
                    @endif
                </form>

                <!-- Live Price Calculation Output -->
                <div class="p-3 bg-light rounded-3 mb-4" id="calculationBox">
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Base Machine / Spray Rent:</span>
                        <span class="fw-semibold" id="calcBaseRate">₹0</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Delivery & Logistics:</span>
                        <span class="fw-semibold" id="calcDelivery">₹0</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Operator / Pilot Charge:</span>
                        <span class="fw-semibold" id="calcOperatorCharge">₹0</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span class="text-muted">Security Deposit (Refundable):</span>
                        <span class="fw-semibold text-success" id="calcDeposit">₹0</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">GST Tax (18%):</span>
                        <span class="fw-semibold" id="calcTax">₹0</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-dark">Estimated Grand Total:</span>
                        <span class="h5 fw-extrabold text-success mb-0" id="calcTotal">₹0</span>
                    </div>
                </div>

                <!-- Primary Booking Actions -->
                <div class="d-grid gap-2">
                    <a id="btnProceedBooking" href="{{ route('bookings.create', $equipment->id) }}" class="btn btn-agri-primary py-3 fs-6">
                        <i class="fa-solid fa-calendar-check me-2"></i> Book This {{ $equipment->is_drone ? 'Drone Spraying' : 'Equipment' }}
                    </a>

                    <a href="tel:+917418191487" class="btn btn-agri-outline py-2 d-flex align-items-center justify-content-center gap-2">
                        <i class="fa-solid fa-phone-volume text-success"></i>
                        <span>Call Support: +91 74181 91487</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.map_picker_modal')
@endsection

@section('scripts')
<script>
    function openMapForPricing() {
        initMapPicker({
            depotLat: {{ $equipment->latitude ?? 12.5218 }},
            depotLng: {{ $equipment->longitude ?? 76.8951 }},
            initialLat: {{ $equipment->latitude ?? 12.5218 }},
            initialLng: {{ $equipment->longitude ?? 76.8951 }},
            showDepot: true,
            onConfirm: function(data) {
                $('#calcDeliveryKm').val(data.distanceKm);
                triggerPriceCalc();
            }
        });
    }

    function triggerPriceCalc() {
        const isDrone = {{ $equipment->is_drone ? 'true' : 'false' }};
        const durationType = $('#calcDurationType').val();

        if (durationType === 'acre' || durationType === 'per_acre') {
            $('#acreageSection').removeClass('d-none');
        } else if (!isDrone) {
            $('#acreageSection').addClass('d-none');
        }

        const payload = {
            _token: '{{ csrf_token() }}',
            start_date: $('#calcStartDate').val(),
            end_date: $('#calcEndDate').val(),
            duration_type: durationType,
            delivery_distance_km: $('#calcDeliveryKm').val(),
            include_operator: $('#calcOperator').is(':checked') ? 1 : 0,
            include_pilot: $('#calcPilot').is(':checked') ? 1 : 0,
            field_acreage: $('#calcFieldAcreage').val() || 0
        };

        $.ajax({
            url: '{{ route('equipment.calculate-price', $equipment->id) }}',
            type: 'POST',
            data: payload,
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    const d = response.data;
                    $('#calcDaysCount').text(d.days_count);
                    $('#calcBaseRate').text('₹' + Number(d.base_rental_amount).toLocaleString());
                    $('#calcDelivery').text('₹' + Number(d.delivery_charge + d.pickup_charge).toLocaleString());
                    $('#calcOperatorCharge').text('₹' + Number(d.operator_charge).toLocaleString());
                    $('#calcDeposit').text('₹' + Number(d.security_deposit).toLocaleString());
                    $('#calcTax').text('₹' + Number(d.tax_amount).toLocaleString());
                    $('#calcTotal').text('₹' + Number(d.total_amount).toLocaleString());

                    // Update proceed booking link params
                    const crop = $('#calcCropType').val() || '';
                    const chem = $('#calcChemicalType').val() || '';
                    const bookUrl = '{{ route('bookings.create', $equipment->id) }}?start_date=' + d.start_date + '&end_date=' + d.end_date + '&duration_type=' + d.duration_type + '&delivery_distance_km=' + payload.delivery_distance_km + '&field_acreage=' + payload.field_acreage + '&crop_type=' + encodeURIComponent(crop) + '&spray_chemical_type=' + encodeURIComponent(chem) + '&include_pilot=' + payload.include_pilot + '&include_operator=' + payload.include_operator;
                    $('#btnProceedBooking').attr('href', bookUrl);
                }
            }
        });
    }

    $(document).ready(function() {
        triggerPriceCalc();
        $('#calcStartDate, #calcEndDate, #calcDurationType, #calcDeliveryKm, #calcOperator, #calcPilot, #calcCropType, #calcChemicalType').on('change input', function() {
            triggerPriceCalc();
        });
    });
</script>
@endsection
