@extends('layouts.admin')

@section('title', 'Rental Requests — AgriRent Pro')
@section('page_title', 'Rental Requests')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-0">Farmer Rental Requests</h5>
            <p class="text-muted small mb-0">Review booking applications and approve equipment dispatch</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light small text-muted text-uppercase">
                <tr>
                    <th>Booking #</th>
                    <th>Farmer / Customer</th>
                    <th>Equipment</th>
                    <th>Dates & Duration</th>
                    <th>Estimated Rent</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($requests as $req)
                    <tr>
                        <td class="fw-bold text-dark">{{ $req->booking_number }}</td>
                        <td>
                            <div class="fw-bold text-dark">{{ $req->customer->name }}</div>
                            <div class="small text-muted"><i class="fa-solid fa-phone me-1"></i> {{ $req->customer->phone }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $req->equipment->name }}</div>
                            <div class="small text-muted">{{ $req->equipment->equipment_code }}</div>
                        </td>
                        <td>
                            <div class="small fw-semibold">{{ $req->rental_start_date->format('d M') }} to {{ $req->rental_end_date->format('d M Y') }}</div>
                            <div class="small text-muted">({{ $req->duration_value }} {{ $req->rental_duration_type }})</div>
                        </td>
                        <td>
                            <span class="fw-bold text-success">₹{{ number_format($req->base_rental_amount, 2) }}</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ in_array($req->booking_status, ['approved', 'confirmed', 'on_rent', 'completed']) ? 'success' : 'warning text-dark' }} text-uppercase">
                                {{ $req->booking_status }}
                            </span>
                        </td>
                        <td class="text-end">
                            @if($req->booking_status === 'requested')
                                <div class="d-inline-flex gap-2">
                                    <form action="{{ route('owner.requests.approve', $req->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fa-solid fa-check me-1"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('owner.requests.reject', $req->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fa-solid fa-xmark me-1"></i> Reject
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="small text-muted">Processed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <p class="mb-0">No rental requests found.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
