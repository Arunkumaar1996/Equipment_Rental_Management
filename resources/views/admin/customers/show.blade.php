@extends('layouts.admin')

@section('title', 'Farmer Profile: ' . $customer->name . ' — AgriRent Pro Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-light border mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Back to CRM</a>
        <h3 class="fw-extrabold text-dark mb-0">{{ $customer->name }}</h3>
        <span class="badge bg-success">Farmer ID: #CUST-{{ str_pad($customer->id, 4, '0', STR_PAD_LEFT) }}</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <div class="text-center mb-3">
                <div class="rounded-circle bg-success text-white mx-auto d-flex align-items-center justify-content-center fw-bold fs-3 mb-2" style="width: 70px; height: 70px;">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                <h5 class="fw-bold mb-0">{{ $customer->name }}</h5>
                <span class="badge bg-{{ $customer->status === 'active' ? 'success' : 'danger' }}">{{ ucfirst($customer->status) }}</span>
            </div>
            <hr>
            <div class="small mb-2"><strong>Phone:</strong> {{ $customer->phone }}</div>
            <div class="small mb-2"><strong>Email:</strong> {{ $customer->email }}</div>
            <div class="small mb-2"><strong>Farm Location:</strong> {{ $customer->village ?? 'Village' }}, {{ $customer->district ?? 'Mandya' }}, {{ $customer->state ?? 'Karnataka' }}</div>
            <div class="small mb-2"><strong>Registered:</strong> {{ $customer->created_at->format('d M Y') }}</div>
            <div class="small mb-0"><strong>KYC Status:</strong> <span class="badge bg-{{ $customer->is_verified ? 'success' : 'warning text-dark' }}">{{ $customer->is_verified ? 'Verified' : 'Pending' }}</span></div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h6 class="fw-bold mb-3 text-dark">Financial Summary</h6>
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">Total Paid:</span>
                <span class="fw-bold text-success">₹{{ number_format($totalSpent) }}</span>
            </div>
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">Outstanding Dues:</span>
                <span class="fw-bold text-danger">₹{{ number_format($outstandingDues) }}</span>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h5 class="fw-bold mb-3 text-dark">Booking History ({{ $customer->customerBookings->count() }})</h5>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Booking #</th>
                            <th>Equipment</th>
                            <th>Dates</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->customerBookings as $b)
                            <tr>
                                <td><a href="{{ route('admin.bookings.show', $b->id) }}" class="fw-bold text-success">{{ $b->booking_number }}</a></td>
                                <td>{{ $b->equipment->name ?? 'Equipment' }}</td>
                                <td>{{ $b->rental_start_date->format('d M') }} – {{ $b->rental_end_date->format('d M') }}</td>
                                <td class="fw-bold">₹{{ number_format($b->total_amount) }}</td>
                                <td><span class="badge bg-{{ in_array($b->booking_status, ['confirmed', 'on_rent', 'completed']) ? 'success' : 'warning text-dark' }}">{{ str_replace('_', ' ', $b->booking_status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">No bookings on record.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
