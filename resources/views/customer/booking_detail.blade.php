@extends('layouts.app')

@section('title', 'Booking #' . $booking->booking_number . ' — AgriRent Pro')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('customer.dashboard') }}" class="text-success text-decoration-none">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('customer.bookings') }}" class="text-success text-decoration-none">Bookings</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $booking->booking_number }}</li>
        </ol>
    </nav>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-extrabold text-dark mb-1">Booking {{ $booking->booking_number }}</h3>
            <span class="badge bg-{{ in_array($booking->booking_status, ['confirmed', 'on_rent', 'completed']) ? 'success' : 'warning text-dark' }} text-uppercase px-3 py-2">
                Status: {{ str_replace('_', ' ', $booking->booking_status) }}
            </span>
        </div>
        <div class="d-flex gap-2">
            @if($booking->booking_status === 'on_rent')
                <a href="{{ route('customer.tracking', $booking->equipment_id) }}" class="btn btn-agri-primary btn-sm">
                    <i class="fa-solid fa-location-crosshairs me-1"></i> Live GPS Tracking
                </a>
            @endif
            @if(in_array($booking->booking_status, ['requested', 'pending_approval', 'approved']))
                <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fa-solid fa-ban me-1"></i> Cancel Booking
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Details -->
        <div class="col-lg-8">
            <!-- Machine Card -->
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h5 class="fw-bold mb-3 text-dark">Rented Agricultural Machinery</h5>
                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3">
                    <img src="{{ $booking->equipment->image_url }}" alt="{{ $booking->equipment->name }}" class="rounded-3 shadow-sm" style="width: 120px; height: 90px; object-fit: cover;">
                    <div>
                        <h5 class="fw-bold text-dark mb-1">{{ $booking->equipment->name }}</h5>
                        <p class="text-muted small mb-1">{{ $booking->equipment->brand }} • {{ $booking->equipment->hp_power ? $booking->equipment->hp_power . ' HP' : 'Drone' }} • {{ $booking->equipment->fuel_type }}</p>
                        <div class="small mb-1"><i class="fa-solid fa-location-dot text-danger me-1"></i> Farm Delivery: <strong>{{ $booking->delivery_address }}</strong></div>

                        @if($booking->is_drone_spraying)
                            <div class="p-2 bg-light-green rounded-3 border border-success border-opacity-25 mt-2">
                                <div class="fw-bold text-success small mb-1"><i class="fa-solid fa-helicopter me-1"></i> Precision Drone Spraying Flight Details</div>
                                <div class="row g-1 small text-dark">
                                    <div class="col-6 col-md-3"><strong>Acreage:</strong> {{ $booking->field_acreage ?? $booking->duration_value }} Acres</div>
                                    <div class="col-6 col-md-3"><strong>Target Crop:</strong> {{ $booking->crop_type ?? 'Paddy' }}</div>
                                    <div class="col-6 col-md-3"><strong>Chemical:</strong> {{ $booking->spray_chemical_type ?? 'Nano Urea' }}</div>
                                    <div class="col-6 col-md-3"><strong>Pilot:</strong> <span class="badge bg-success">DGCA Certified</span></div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Handover Inspection & Condition -->
            @if($booking->rental && $booking->rental->inspections->isNotEmpty())
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-clipboard-check text-success me-2"></i> Digital Handover & Inspection Log</h5>
                    @foreach($booking->rental->inspections as $insp)
                        <div class="p-3 bg-light rounded-3 mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-{{ $insp->inspection_type === 'pre_handover' ? 'info' : 'success' }} text-uppercase">
                                    {{ $insp->inspection_type === 'pre_handover' ? 'Pre-Handover Inspection' : 'Post-Return Inspection' }}
                                </span>
                                <span class="small text-muted">{{ $insp->inspection_date->format('d M Y, h:i A') }}</span>
                            </div>
                            <div class="row g-2 small text-dark">
                                <div class="col-6 col-md-3"><strong>Meter:</strong> {{ $insp->meter_reading }} hrs</div>
                                <div class="col-6 col-md-3"><strong>Engine:</strong> {{ ucfirst($insp->engine_status) }}</div>
                                <div class="col-6 col-md-3"><strong>Fuel:</strong> {{ $insp->fuel_level_percentage }}%</div>
                                <div class="col-6 col-md-3"><strong>Hydraulics:</strong> {{ ucfirst($insp->hydraulic_status) }}</div>
                            </div>
                            @if($insp->inspector_notes)
                                <div class="small text-muted mt-2"><strong>Notes:</strong> {{ $insp->inspector_notes }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Review Submission Form (if completed and not yet reviewed) -->
            @if($booking->booking_status === 'completed' && !$booking->review)
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h5 class="fw-bold mb-2 text-dark"><i class="fa-solid fa-star text-warning me-2"></i> Rate & Review Your Experience</h5>
                    <p class="text-muted small mb-3">Help other farmers in your region by rating the machine performance and service.</p>
                    <form action="{{ route('customer.reviews.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Rating (1 to 5 Stars)</label>
                            <select name="rating" class="form-select form-select-sm" style="max-width: 150px;">
                                <option value="5" selected>⭐⭐⭐⭐⭐ (5/5)</option>
                                <option value="4">⭐⭐⭐⭐ (4/5)</option>
                                <option value="3">⭐⭐⭐ (3/5)</option>
                                <option value="2">⭐⭐ (2/5)</option>
                                <option value="1">⭐ (1/5)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Review Title</label>
                            <input type="text" name="review_title" class="form-control" placeholder="e.g. Excellent tractor and timely delivery" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Detailed Review</label>
                            <textarea name="review_text" class="form-control" rows="3" placeholder="Share your experience on fuel efficiency, power, operator assistance..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-agri-primary btn-sm">Submit Review</button>
                    </form>
                </div>
            @elseif($booking->review)
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                    <h5 class="fw-bold mb-2 text-dark"><i class="fa-solid fa-star text-warning me-2"></i> Your Submitted Review</h5>
                    <div class="text-warning mb-1">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fa-solid fa-star {{ $i <= $booking->review->rating ? '' : 'text-muted opacity-25' }}"></i>
                        @endfor
                        <strong class="text-dark ms-1">{{ $booking->review->review_title }}</strong>
                    </div>
                    <p class="text-muted small mb-0">{{ $booking->review->review_text }}</p>
                </div>
            @endif
        </div>

        <!-- Sidebar Financials -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h5 class="fw-bold mb-3 text-dark">Rental Price Breakdown</h5>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Base Machine Rent:</span>
                    <span class="fw-semibold">₹{{ number_format($booking->base_rental_amount, 2) }}</span>
                </div>
                @if($booking->delivery_charge > 0)
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Delivery Transport:</span>
                        <span class="fw-semibold">₹{{ number_format($booking->delivery_charge, 2) }}</span>
                    </div>
                @endif
                @if($booking->operator_charge > 0)
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Certified Operator:</span>
                        <span class="fw-semibold">₹{{ number_format($booking->operator_charge, 2) }}</span>
                    </div>
                @endif
                @if($booking->security_deposit > 0)
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Refundable Deposit:</span>
                        <span class="fw-semibold text-success">₹{{ number_format($booking->security_deposit, 2) }}</span>
                    </div>
                @endif
                @if($booking->tax_amount > 0)
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">GST Tax (18%):</span>
                        <span class="fw-semibold">₹{{ number_format($booking->tax_amount, 2) }}</span>
                    </div>
                @endif
                <hr class="my-2">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fw-bold text-dark">Grand Total:</span>
                    <span class="h5 fw-extrabold text-success mb-0">₹{{ number_format($booking->total_amount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Paid to Date:</span>
                    <span class="fw-bold text-success">₹{{ number_format($booking->paid_amount, 2) }}</span>
                </div>
                <div class="d-flex justify-content-between small mb-3">
                    <span class="text-muted">Balance Due:</span>
                    <span class="fw-bold text-danger">₹{{ number_format($booking->balance_amount, 2) }}</span>
                </div>

                @if($booking->invoices->isNotEmpty())
                    <a href="{{ route('customer.invoices.show', $booking->invoices->first()->id) }}" class="btn btn-agri-outline btn-sm w-100 mb-2">
                        <i class="fa-solid fa-file-invoice me-1"></i> View Itemized Invoice
                    </a>
                @endif
            </div>

            <!-- Farmer Support Card -->
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-light text-center">
                <i class="fa-solid fa-headset fa-2x text-success mb-2"></i>
                <h6 class="fw-bold mb-1">Need Assistance?</h6>
                <p class="small text-muted mb-2">Our technical agri-fleet support team is ready to help you 24/7.</p>
                <a href="tel:+917418191487" class="btn btn-sm btn-agri-primary">
                    <i class="fa-solid fa-phone me-1"></i> +91 74181 91487
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
