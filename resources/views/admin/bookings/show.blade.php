@extends('layouts.admin')

@section('title', 'Manage Booking ' . $booking->booking_number)
@section('page_title', 'Booking Control: ' . $booking->booking_number)

@section('content')
<!-- Action Ribbon -->
<div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="badge bg-{{ in_array($booking->booking_status, ['confirmed', 'on_rent', 'completed']) ? 'success' : ($booking->booking_status === 'cancelled' ? 'danger' : 'warning text-dark') }} fs-6 text-uppercase px-3 py-2">
                {{ str_replace('_', ' ', $booking->booking_status) }}
            </span>
            <div class="small text-muted">
                Source: <strong>{{ strtoupper(str_replace('_', ' ', $booking->booking_source)) }}</strong>
                @if($booking->call_reference)
                    ({{ $booking->call_reference }})
                @endif
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <!-- Record Payment Trigger -->
            @if($booking->balance_amount > 0)
                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal">
                    <i class="fa-solid fa-indian-rupee-sign me-1"></i> Record Payment
                </button>
            @endif

            <!-- Approve Request Trigger -->
            @if(in_array($booking->booking_status, ['requested', 'pending_approval']))
                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="booking_status" value="approved">
                    <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fa-solid fa-check me-1"></i> Approve Booking
                    </button>
                </form>
                <form action="{{ route('admin.bookings.status', $booking->id) }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="booking_status" value="rejected">
                    <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="fa-solid fa-xmark me-1"></i> Reject
                    </button>
                </form>
            @endif

            <!-- Handover / Dispatch Trigger -->
            @if(in_array($booking->booking_status, ['approved', 'confirmed']))
                <button class="btn btn-sm btn-agri-primary" data-bs-toggle="modal" data-bs-target="#handoverModal">
                    <i class="fa-solid fa-truck-ramp-box me-1"></i> Handover & Start Rental
                </button>
            @endif

            <!-- Return Equipment Trigger -->
            @if($booking->booking_status === 'on_rent' && $booking->rental)
                <button class="btn btn-sm btn-warning text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#returnModal">
                    <i class="fa-solid fa-rotate-left me-1"></i> Process Return & Settle
                </button>
            @endif
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Left Column: Customer & Machine Details -->
    <div class="col-lg-8">
        <!-- Customer & Delivery Address -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-user text-success me-2"></i> Customer / Farmer Profile</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="small text-muted">Customer Name</div>
                    <div class="fw-bold text-dark fs-6">{{ $booking->customer->name }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted">Mobile Number</div>
                    <div class="fw-bold text-dark fs-6">
                        <a href="tel:{{ $booking->customer->phone }}" class="text-decoration-none text-success">
                            <i class="fa-solid fa-phone me-1"></i> {{ $booking->customer->phone }}
                        </a>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted">Email Address</div>
                    <div>{{ $booking->customer->email }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small text-muted">Region</div>
                    <div>{{ $booking->customer->village ?? 'Farm' }}, {{ $booking->customer->district ?? 'Mandya' }}</div>
                </div>
                <div class="col-12"><hr class="my-2"></div>
                <div class="col-12">
                    <div class="small text-muted">Delivery Address Destination</div>
                    <div class="fw-semibold text-dark"><i class="fa-solid fa-location-dot text-danger me-1"></i> {{ $booking->delivery_address }}</div>
                </div>
                @if($booking->notes)
                    <div class="col-12">
                        <div class="small text-muted">Customer Notes</div>
                        <div class="p-2 bg-light rounded text-secondary small">{{ $booking->notes }}</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Equipment Information -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-tractor text-success me-2"></i> Assigned Machinery</h5>
            <div class="d-flex align-items-center gap-3">
                <img src="{{ $booking->equipment->image_url }}" alt="{{ $booking->equipment->name }}" class="rounded-3 shadow-sm" style="width: 100px; height: 75px; object-fit: cover;">
                <div>
                    <h5 class="fw-bold text-dark mb-1">{{ $booking->equipment->name }}</h5>
                    <div class="small text-muted mb-1">{{ $booking->equipment->equipment_code }} • {{ $booking->equipment->brand }} • {{ $booking->equipment->hp_power ? $booking->equipment->hp_power . ' HP' : 'Drone' }}</div>
                    <div class="small text-muted">Current Meter: <strong>{{ number_format($booking->equipment->meter_reading, 1) }} hrs</strong></div>

                    @if($booking->is_drone_spraying)
                        <div class="p-2 bg-light-green rounded-3 border border-success border-opacity-25 mt-2">
                            <div class="fw-bold text-success small mb-1"><i class="fa-solid fa-helicopter me-1"></i> Precision Drone Spraying Parameters</div>
                            <div class="row g-2 small text-dark">
                                <div class="col-6 col-md-3"><strong>Acreage:</strong> {{ $booking->field_acreage ?? $booking->duration_value }} Acres</div>
                                <div class="col-6 col-md-3"><strong>Target Crop:</strong> {{ $booking->crop_type ?? 'Paddy' }}</div>
                                <div class="col-6 col-md-3"><strong>Chemical:</strong> {{ $booking->spray_chemical_type ?? 'Nano Urea' }}</div>
                                <div class="col-6 col-md-3"><strong>Pilot:</strong> <span class="badge bg-success">DGCA Certified Assigned</span></div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Digital Inspection History -->
        @if($booking->rental && $booking->rental->inspections->isNotEmpty())
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
                <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-clipboard-check text-success me-2"></i> Handover & Return Digital Inspections</h5>
                @foreach($booking->rental->inspections as $insp)
                    <div class="p-3 bg-light rounded-3 mb-3 border">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-{{ $insp->inspection_type === 'pre_handover' ? 'primary' : 'success' }} text-uppercase">
                                {{ $insp->inspection_type === 'pre_handover' ? 'Pre-Handover Inspection' : 'Post-Return Inspection' }}
                            </span>
                            <span class="small text-muted">{{ $insp->inspection_date->format('d M Y, h:i A') }}</span>
                        </div>
                        <div class="row g-2 small text-dark">
                            <div class="col-4 col-md-2"><strong>Meter:</strong> {{ $insp->meter_reading }} hrs</div>
                            <div class="col-4 col-md-2"><strong>Engine:</strong> {{ ucfirst($insp->engine_status) }}</div>
                            <div class="col-4 col-md-2"><strong>Fuel:</strong> {{ $insp->fuel_level_percentage }}%</div>
                            <div class="col-4 col-md-2"><strong>Tyres:</strong> {{ ucfirst($insp->tyres_status) }}</div>
                            <div class="col-4 col-md-2"><strong>Hydraulics:</strong> {{ ucfirst($insp->hydraulic_status) }}</div>
                            <div class="col-4 col-md-2"><strong>Body:</strong> {{ ucfirst($insp->body_condition) }}</div>
                        </div>
                        @if($insp->inspector_notes)
                            <div class="small text-muted mt-2"><strong>Notes:</strong> {{ $insp->inspector_notes }}</div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Damage Reports (if any) -->
        @if($booking->rental && $booking->rental->damageReports->isNotEmpty())
            <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white border-start border-4 border-danger">
                <h5 class="fw-bold mb-3 text-danger"><i class="fa-solid fa-triangle-exclamation me-2"></i> Damage Reports & Liability</h5>
                @foreach($booking->rental->damageReports as $dmg)
                    <div class="p-3 bg-light rounded-3 mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold text-dark">{{ $dmg->damage_type }}</span>
                            <span class="badge bg-danger text-uppercase">{{ $dmg->severity }}</span>
                        </div>
                        <p class="small text-muted mb-2">{{ $dmg->description }}</p>
                        <div class="row g-2 small">
                            <div class="col-6"><strong>Estimated Cost:</strong> ₹{{ number_format($dmg->estimated_repair_cost, 2) }}</div>
                            <div class="col-6"><strong>Customer Liability:</strong> ₹{{ number_format($dmg->customer_liability_amount, 2) }}</div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Right Column: Financials & Payments Ledger -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <h5 class="fw-bold mb-3 text-dark">Billing Statement</h5>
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
                    <span class="text-muted">Security Deposit:</span>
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
                <span class="fw-bold text-dark">Total Amount:</span>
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

            <button class="btn btn-sm btn-agri-primary w-100" data-bs-toggle="modal" data-bs-target="#paymentModal">
                <i class="fa-solid fa-plus me-1"></i> Add Payment Entry
            </button>
        </div>

        <!-- Payments History -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold mb-3 text-dark">Payments Received</h5>
            @forelse($booking->payments as $pay)
                <div class="p-2 bg-light rounded-3 mb-2 small">
                    <div class="d-flex justify-content-between fw-bold text-dark">
                        <span>{{ $pay->payment_number }}</span>
                        <span class="text-success">₹{{ number_format($pay->amount, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between text-muted mt-1" style="font-size: 0.72rem;">
                        <span>{{ strtoupper($pay->payment_method) }} • {{ $pay->transaction_reference }}</span>
                        <span>{{ $pay->payment_date->format('d M Y') }}</span>
                    </div>
                </div>
            @empty
                <div class="text-center py-3 text-muted small">No payment entries recorded yet.</div>
            @endforelse
        </div>
    </div>
</div>

<!-- Modal 1: Handover / Dispatch Checklist Modal -->
<div class="modal fade" id="handoverModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-success"><i class="fa-solid fa-clipboard-check me-2"></i> Pre-Handover Vehicle Inspection</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.bookings.handover', $booking->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Current Meter Reading (hrs)</label>
                            <input type="number" step="0.1" name="meter_reading" class="form-control" value="{{ $booking->equipment->meter_reading }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Fuel Level (%)</label>
                            <input type="number" name="fuel_level_percentage" class="form-control" value="100" min="0" max="100" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Engine Health</label>
                            <select name="engine_status" class="form-select" required>
                                <option value="good" selected>Good / Normal</option>
                                <option value="fair">Fair</option>
                                <option value="needs_attention">Needs Attention</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Tyres Condition</label>
                            <select name="tyres_status" class="form-select" required>
                                <option value="good" selected>Good Condition</option>
                                <option value="fair">Fair</option>
                                <option value="worn">Worn</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Battery Status</label>
                            <select name="battery_status" class="form-select" required>
                                <option value="good" selected>Fully Charged (Good)</option>
                                <option value="fair">Fair</option>
                                <option value="weak">Weak</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Hydraulic System</label>
                            <select name="hydraulic_status" class="form-select" required>
                                <option value="good" selected>Good / No Leaks</option>
                                <option value="leaking">Minor Leak</option>
                                <option value="na">Not Applicable</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Lights & Indicators</label>
                            <select name="lights_status" class="form-select" required>
                                <option value="working" selected>All Working</option>
                                <option value="partially_working">Partially Working</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Body Condition</label>
                            <select name="body_condition" class="form-select" required>
                                <option value="clean_no_damage" selected>Clean / No Damage</option>
                                <option value="minor_scratches">Minor Scratches</option>
                                <option value="dents">Dents Observed</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Inspector Remarks / Existing Notes</label>
                            <textarea name="inspector_notes" class="form-control" rows="2" placeholder="Note down any existing scratch or special attachment..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-agri-primary px-4">Complete Handover & Dispatch</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal 2: Return & Settlement Modal -->
@if($booking->rental)
<div class="modal fade" id="returnModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-success"><i class="fa-solid fa-rotate-left me-2"></i> Equipment Return & Inspection</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.rentals.return', $booking->rental->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Closing Meter Reading (hrs)</label>
                            <input type="number" step="0.1" name="end_meter_reading" class="form-control" value="{{ $booking->rental->start_meter_reading + 15 }}" min="{{ $booking->rental->start_meter_reading }}" required>
                            <div class="small text-muted">Start was: {{ $booking->rental->start_meter_reading }} hrs</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Body Condition on Return</label>
                            <select name="body_condition" class="form-select" required>
                                <option value="clean_no_damage" selected>Clean / No New Damage</option>
                                <option value="minor_scratches">Minor Scratches</option>
                                <option value="damaged">Damage Observed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Damage Severity (if any)</label>
                            <select name="damage_severity" class="form-select">
                                <option value="none" selected>No Damage</option>
                                <option value="minor">Minor Damage</option>
                                <option value="moderate">Moderate Damage</option>
                                <option value="severe">Severe Damage</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Estimated Repair Cost (₹)</label>
                            <input type="number" name="damage_estimated_cost" class="form-control" value="0">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Deposit Refund Amount (₹)</label>
                            <input type="number" name="deposit_refund_amount" class="form-control" value="{{ $booking->security_deposit }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Return Inspection Notes</label>
                            <textarea name="inspector_notes" class="form-control" rows="2" placeholder="Enter post-return remarks..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success px-4">Complete Return & Close Rental</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

<!-- Modal 3: Record Payment Modal -->
<div class="modal fade" id="paymentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-success"><i class="fa-solid fa-indian-rupee-sign me-2"></i> Record Customer Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.bookings.payment', $booking->id) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Payment Amount (INR)</label>
                        <input type="number" step="0.01" name="amount" class="form-control fs-5 fw-bold text-success" value="{{ $booking->balance_amount }}" max="{{ $booking->balance_amount }}" required>
                        <div class="small text-muted">Outstanding Balance: ₹{{ number_format($booking->balance_amount, 2) }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Payment Method</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="upi" selected>UPI / QR Code</option>
                            <option value="cash">Cash in Hand</option>
                            <option value="bank_transfer">Direct Bank Transfer / NEFT</option>
                            <option value="card">Debit / Credit Card</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Transaction Reference / UTR</label>
                        <input type="text" name="transaction_reference" class="form-control" placeholder="e.g. UPI8833992211">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Notes</label>
                        <textarea name="notes" class="form-control" rows="2" placeholder="Payment received by staff at field..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success px-4">Record Payment Entry</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
