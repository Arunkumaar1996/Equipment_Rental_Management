@extends('layouts.app')

@section('title', 'My Equipment Bookings — AgriRent Pro')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">My Bookings & Rentals</h3>
            <p class="text-muted small mb-0">Track all your equipment reservations and active field hires</p>
        </div>
        <a href="{{ route('equipment.index') }}" class="btn btn-agri-primary btn-sm">
            <i class="fa-solid fa-plus me-1"></i> New Booking
        </a>
    </div>

    <!-- Filter Tabs -->
    <ul class="nav nav-pills mb-4 gap-2">
        <li class="nav-item">
            <a class="nav-link rounded-pill py-2 px-3 {{ empty($status) ? 'active bg-success' : 'bg-white text-muted border' }}" href="{{ route('customer.bookings') }}">All</a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill py-2 px-3 {{ $status === 'requested' ? 'active bg-success' : 'bg-white text-muted border' }}" href="{{ route('customer.bookings', ['status' => 'requested']) }}">Requested</a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill py-2 px-3 {{ $status === 'confirmed' ? 'active bg-success' : 'bg-white text-muted border' }}" href="{{ route('customer.bookings', ['status' => 'confirmed']) }}">Confirmed</a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill py-2 px-3 {{ $status === 'on_rent' ? 'active bg-success' : 'bg-white text-muted border' }}" href="{{ route('customer.bookings', ['status' => 'on_rent']) }}">On Rent</a>
        </li>
        <li class="nav-item">
            <a class="nav-link rounded-pill py-2 px-3 {{ $status === 'completed' ? 'active bg-success' : 'bg-white text-muted border' }}" href="{{ route('customer.bookings', ['status' => 'completed']) }}">Completed</a>
        </li>
    </ul>

    <!-- Bookings Cards / Table -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">Booking Ref</th>
                        <th>Equipment</th>
                        <th>Rental Period</th>
                        <th>Total Amount</th>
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
                                <div class="small text-muted">{{ $b->booking_date->format('d M Y') }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $b->equipment->image_url }}" alt="{{ $b->equipment->name }}" class="rounded" style="width: 45px; height: 35px; object-fit: cover;">
                                    <div>
                                        <div class="fw-bold text-dark small">{{ $b->equipment->name }}</div>
                                        <div class="text-muted" style="font-size: 0.72rem;">{{ $b->equipment->brand }} • {{ $b->equipment->hp_power }} HP</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold">{{ $b->rental_start_date->format('d M Y') }}</div>
                                <div class="small text-muted">to {{ $b->rental_end_date->format('d M Y') }} ({{ $b->duration_value }} {{ $b->rental_duration_type }})</div>
                            </td>
                            <td>
                                <span class="fw-bold text-success">₹{{ number_format($b->total_amount, 2) }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $b->payment_status === 'paid' ? 'success' : 'warning text-dark' }} text-uppercase" style="font-size: 0.7rem;">
                                    {{ $b->payment_status }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ in_array($b->booking_status, ['confirmed', 'on_rent', 'completed']) ? 'success' : ($b->booking_status === 'cancelled' ? 'danger' : 'primary') }} text-uppercase" style="font-size: 0.7rem;">
                                    {{ $b->booking_status }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('customer.bookings.show', $b->id) }}" class="btn btn-outline-secondary" title="View Details">
                                        <i class="fa-solid fa-eye"></i> Details
                                    </a>
                                    @if($b->booking_status === 'on_rent')
                                        <a href="{{ route('customer.tracking', $b->equipment_id) }}" class="btn btn-outline-success" title="Live Track">
                                            <i class="fa-solid fa-location-crosshairs"></i> Track
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-calendar-xmark fa-2x mb-2 opacity-50"></i>
                                <p class="mb-0">No bookings found for the selected filter.</p>
                            </td>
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
</div>
@endsection
