@extends('layouts.admin')

@section('title', 'Booking Management — AgriRent Pro')
@section('page_title', 'Rental Bookings & Dispatch')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Equipment Bookings Ledger</h5>
            <p class="text-muted small mb-0">Track bookings, approvals, handovers, payments and return inspections</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.call_booking.create') }}" class="btn btn-agri-accent btn-sm">
                <i class="fa-solid fa-phone-volume me-1"></i> Phone Order
            </a>
        </div>
    </div>

    <!-- Filters -->
    <form action="{{ route('admin.bookings.index') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="q" class="form-control form-control-sm bg-light" placeholder="Search Booking #, Customer Name, Phone, Machine..." value="{{ request('q') }}">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select form-select-sm bg-light">
                <option value="">All Statuses</option>
                <option value="requested" {{ request('status') === 'requested' ? 'selected' : '' }}>Requested</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="on_rent" {{ request('status') === 'on_rent' ? 'selected' : '' }}>On Rent</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-dark btn-sm w-100"><i class="fa-solid fa-filter me-1"></i> Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light small text-muted text-uppercase">
                <tr>
                    <th class="ps-4">Booking #</th>
                    <th>Customer</th>
                    <th>Equipment</th>
                    <th>Schedule</th>
                    <th>Total & Balance</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $b)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-dark">{{ $b->booking_number }}</span>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $b->booking_date->format('d M Y') }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark small">{{ $b->customer->name }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;"><i class="fa-solid fa-phone me-1"></i> {{ $b->customer->phone }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark small">{{ $b->equipment->name }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $b->equipment->equipment_code }}</div>
                        </td>
                        <td>
                            <div class="small fw-semibold">{{ $b->rental_start_date->format('d M') }} – {{ $b->rental_end_date->format('d M Y') }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $b->duration_value }} {{ $b->rental_duration_type }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark small">₹{{ number_format($b->total_amount, 2) }}</div>
                            @if($b->balance_amount > 0)
                                <div class="text-danger" style="font-size: 0.72rem;">Bal: ₹{{ number_format($b->balance_amount, 2) }}</div>
                            @else
                                <div class="text-success" style="font-size: 0.72rem;">Paid in Full</div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $b->payment_status === 'paid' ? 'success' : 'warning text-dark' }} text-uppercase" style="font-size: 0.68rem;">
                                {{ $b->payment_status }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ in_array($b->booking_status, ['confirmed', 'on_rent', 'completed']) ? 'success' : ($b->booking_status === 'cancelled' ? 'danger' : 'primary') }} text-uppercase" style="font-size: 0.68rem;">
                                {{ $b->booking_status }}
                            </span>
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.bookings.show', $b->id) }}" class="btn btn-sm btn-outline-secondary" style="font-size: 0.78rem;">
                                Manage & Dispatch <i class="fa-solid fa-chevron-right ms-1"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">No bookings found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($bookings->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">
            {{ $bookings->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
