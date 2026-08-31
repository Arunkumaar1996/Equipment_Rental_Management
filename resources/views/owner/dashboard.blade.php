@extends('layouts.admin')

@section('title', 'Owner Dashboard — AgriRent Pro')
@section('page_title', 'Equipment Owner Dashboard')

@section('content')
<!-- Header Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                    <i class="fa-solid fa-tractor fs-4"></i>
                </div>
                <div>
                    <div class="h4 fw-bold mb-0 text-success">{{ $fleetCount }}</div>
                    <div class="small text-muted">My Machinery</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-info bg-opacity-10 text-info p-3">
                    <i class="fa-solid fa-clock fs-4"></i>
                </div>
                <div>
                    <div class="h4 fw-bold mb-0 text-info">{{ $rentedCount }}</div>
                    <div class="small text-muted">Currently on Rent</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                    <i class="fa-solid fa-bell fs-4"></i>
                </div>
                <div>
                    <div class="h4 fw-bold mb-0 text-warning">{{ $pendingRequests->count() }}</div>
                    <div class="small text-muted">Pending Requests</div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                    <i class="fa-solid fa-indian-rupee-sign fs-4"></i>
                </div>
                <div>
                    <div class="h4 fw-bold mb-0 text-primary">₹{{ number_format($totalEarnings) }}</div>
                    <div class="small text-muted">Total Gross Earnings</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Pending Rental Requests -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-bell text-warning me-2"></i> Pending Farmer Rental Requests</h5>
        <a href="{{ route('owner.requests') }}" class="small text-success fw-semibold text-decoration-none">View All</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light small text-muted text-uppercase">
                <tr>
                    <th>Farmer</th>
                    <th>Requested Machine</th>
                    <th>Dates & Duration</th>
                    <th>Estimated Rent</th>
                    <th class="text-end">Approve / Reject</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendingRequests as $req)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $req->customer->name }}</div>
                            <div class="small text-muted"><i class="fa-solid fa-phone me-1"></i> {{ $req->customer->phone }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $req->equipment->name }}</div>
                            <div class="small text-muted">{{ $req->equipment->brand }} • {{ $req->equipment->equipment_code }}</div>
                        </td>
                        <td>
                            <div class="small fw-semibold">{{ $req->rental_start_date->format('d M') }} to {{ $req->rental_end_date->format('d M Y') }}</div>
                            <div class="small text-muted">({{ $req->duration_value }} {{ $req->rental_duration_type }})</div>
                        </td>
                        <td>
                            <span class="fw-bold text-success">₹{{ number_format($req->base_rental_amount, 2) }}</span>
                        </td>
                        <td class="text-end">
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
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            <p class="mb-0 small">No pending rental requests at the moment.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- My Registered Fleet -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-tractor text-success me-2"></i> My Fleet Catalog</h5>
        <a href="{{ route('owner.equipment.create') }}" class="btn btn-agri-primary btn-sm">
            <i class="fa-solid fa-plus me-1"></i> List New Equipment
        </a>
    </div>

    <div class="row g-3">
        @forelse($equipmentList as $eq)
            <div class="col-md-6 col-lg-4">
                <div class="p-3 border rounded-3 bg-light">
                    <div class="d-flex gap-3 align-items-center mb-2">
                        <img src="{{ $eq->image_url }}" alt="{{ $eq->name }}" class="rounded-3" style="width: 75px; height: 60px; object-fit: cover;">
                        <div>
                            <h6 class="fw-bold text-dark mb-0">{{ $eq->name }}</h6>
                            <div class="small text-muted">{{ $eq->brand }} • {{ $eq->hp_power }} HP</div>
                            <span class="badge bg-{{ $eq->status === 'available' ? 'success' : 'primary' }} text-uppercase" style="font-size: 0.68rem;">
                                {{ str_replace('_', ' ', $eq->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                        <span class="text-muted">Rate: <strong>₹{{ number_format($eq->pricing->daily_rate ?? 0) }}/day</strong></span>
                        <span class="badge bg-light text-success border">Verified</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-4 text-muted">
                <p class="mb-0">You haven't listed any equipment yet. Click "List New Equipment" above to start earning!</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
