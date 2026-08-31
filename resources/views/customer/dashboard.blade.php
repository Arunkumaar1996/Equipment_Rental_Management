@extends('layouts.app')

@section('title', 'Farmer Dashboard — AgriRent Pro')

@section('content')
<div class="container py-4">
    <!-- Farmer Greeting Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-1 rounded-pill mb-1">
                <i class="fa-solid fa-seedling me-1"></i> Farmer Portal
            </span>
            <h3 class="fw-extrabold text-dark mb-0">Namaste, {{ $user->name }}!</h3>
            <p class="text-muted small mb-0">{{ $user->village ?? 'Village Farm' }}, {{ $user->district ?? 'Mandya' }}</p>
        </div>
        <div>
            <a href="{{ route('equipment.index') }}" class="btn btn-agri-primary btn-sm px-3">
                <i class="fa-solid fa-plus me-1"></i> Rent New Equipment
            </a>
        </div>
    </div>

    <!-- Quick Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                        <i class="fa-solid fa-tractor fs-4"></i>
                    </div>
                    <div>
                        <div class="h4 fw-bold mb-0 text-success">{{ $activeRentals->count() }}</div>
                        <div class="small text-muted">Active Rentals</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                        <i class="fa-solid fa-calendar-check fs-4"></i>
                    </div>
                    <div>
                        <div class="h4 fw-bold mb-0 text-warning">{{ $totalBookingsCount }}</div>
                        <div class="small text-muted">Total Bookings</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                        <i class="fa-solid fa-indian-rupee-sign fs-4"></i>
                    </div>
                    <div>
                        <div class="h4 fw-bold mb-0 text-primary">₹{{ number_format($totalSpent) }}</div>
                        <div class="small text-muted">Total Spent</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 bg-info bg-opacity-10 text-info p-3">
                        <i class="fa-solid fa-shield-halved fs-4"></i>
                    </div>
                    <div>
                        <div class="h5 fw-bold mb-0 text-info">Verified</div>
                        <div class="small text-muted">Account Status</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Active Equipment on Rent (Live Tracking Highlight) -->
    @if($activeRentals->isNotEmpty())
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white border-start border-4 border-success">
            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-location-crosshairs text-danger me-2"></i> Currently Active on Your Farm</h5>
            <div class="row g-3">
                @foreach($activeRentals as $rental)
                    <div class="col-md-6">
                        <div class="p-3 bg-light rounded-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $rental->equipment->image_url }}" alt="{{ $rental->equipment->name }}" class="rounded-3" style="width: 70px; height: 55px; object-fit: cover;">
                                <div>
                                    <h6 class="fw-bold text-dark mb-0">{{ $rental->equipment->name }}</h6>
                                    <div class="small text-muted">Rental No: {{ $rental->rental_number }}</div>
                                    <span class="badge bg-success text-uppercase" style="font-size: 0.68rem;">Working in Field</span>
                                </div>
                            </div>
                            <div>
                                <a href="{{ route('customer.tracking', $rental->equipment_id) }}" class="btn btn-sm btn-agri-primary d-flex align-items-center gap-1">
                                    <i class="fa-solid fa-map-location-dot"></i> Live GPS Track
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="row g-4">
        <!-- Upcoming & Recent Bookings -->
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0">My Recent Bookings</h5>
                    <a href="{{ route('customer.bookings') }}" class="small text-success fw-semibold text-decoration-none">View All</a>
                </div>

                @forelse($upcomingBookings as $b)
                    <div class="p-3 border rounded-3 mb-2 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold text-dark">{{ $b->equipment->name }}</div>
                            <div class="small text-muted">
                                <i class="fa-solid fa-calendar me-1"></i> {{ $b->rental_start_date->format('d M') }} to {{ $b->rental_end_date->format('d M Y') }}
                            </div>
                            <div class="small fw-semibold text-success">₹{{ number_format($b->total_amount, 2) }}</div>
                        </div>
                        <div class="text-end">
                            <span class="badge bg-{{ in_array($b->booking_status, ['confirmed', 'on_rent', 'completed']) ? 'success' : 'warning' }} text-uppercase mb-2 d-inline-block">
                                {{ $b->booking_status }}
                            </span>
                            <div>
                                <a href="{{ route('customer.bookings.show', $b->id) }}" class="btn btn-outline-secondary btn-sm" style="font-size: 0.75rem;">Details</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fa-solid fa-calendar-xmark fs-2 mb-2"></i>
                        <p class="small mb-0">No bookings yet. Explore machinery to start your first rental.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Invoices & Receipts -->
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0">Recent Invoices</h5>
                    <a href="{{ route('customer.invoices') }}" class="small text-success fw-semibold text-decoration-none">View All</a>
                </div>

                @forelse($recentInvoices as $inv)
                    <div class="p-3 bg-light rounded-3 mb-2 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $inv->invoice_number }}</div>
                            <div class="small text-muted">{{ $inv->created_at->format('d M Y') }}</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-dark" style="font-size: 0.88rem;">₹{{ number_format($inv->total_amount, 2) }}</div>
                            <span class="badge bg-{{ $inv->status === 'paid' ? 'success' : 'danger' }}" style="font-size: 0.65rem;">
                                {{ $inv->status }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <p class="small mb-0">No invoices generated yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
