@extends('layouts.admin')

@section('title', 'Farmers & Customers CRM — AgriRent Pro Admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-extrabold text-dark mb-0">👨‍🌾 Farmers & Customers CRM</h3>
        <p class="text-muted small mb-0">Manage registered farmers, KYC verifications, rental spending, and account statuses.</p>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Total Farmers</div>
            <div class="stat-value text-dark">{{ $stats['total_customers'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Active Accounts</div>
            <div class="stat-value text-success">{{ $stats['active_customers'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">KYC Verified</div>
            <div class="stat-value text-primary">{{ $stats['kyc_verified'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Lifetime Spend Volume</div>
            <div class="stat-value text-success">₹{{ number_format($stats['total_customer_revenue']) }}</div>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
    <form action="{{ route('admin.customers.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-6">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="q" class="form-control" placeholder="Search farmer name, phone, email, village..." value="{{ $search }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-agri-primary w-100">Filter</button>
            <a href="{{ route('admin.customers.index') }}" class="btn btn-sm btn-light">Reset</a>
        </div>
    </form>
</div>

<!-- Customers Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Farmer Details</th>
                    <th>Phone & Email</th>
                    <th>Location / Village</th>
                    <th>KYC Status</th>
                    <th>Total Bookings</th>
                    <th>Lifetime Spent</th>
                    <th>Account Status</th>
                    <th class="pe-4 text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                    {{ strtoupper(substr($c->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $c->name }}</div>
                                    <div class="small text-muted">ID: #CUST-{{ str_pad($c->id, 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="small fw-semibold text-dark">{{ $c->phone }}</div>
                            <div class="small text-muted">{{ $c->email }}</div>
                        </td>
                        <td>
                            <div class="small fw-semibold text-dark">{{ $c->village ?? 'Village Farm' }}</div>
                            <div class="small text-muted">{{ $c->district ?? 'Mandya' }}, {{ $c->state ?? 'Karnataka' }}</div>
                        </td>
                        <td>
                            @if($c->is_verified)
                                <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i> KYC Verified</span>
                            @else
                                <form action="{{ route('admin.customers.verify_kyc', $c->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-xs btn-outline-warning small py-0 px-2" title="Click to verify Aadhaar / Land Document">
                                        <i class="fa-solid fa-clock me-1"></i> Verify KYC
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $c->customer_bookings_count ?? 0 }} Bookings</span>
                        </td>
                        <td>
                            <div class="fw-bold text-success">₹{{ number_format($c->total_spent ?? 0) }}</div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $c->status === 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($c->status) }}
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.customers.show', $c->id) }}" class="btn btn-sm btn-light border" title="View Full Profile">
                                    <i class="fa-solid fa-eye text-primary"></i>
                                </a>
                                <form action="{{ route('admin.customers.toggle_status', $c->id) }}" method="POST" onsubmit="return confirm('Toggle status for this customer?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-light border text-{{ $c->status === 'active' ? 'danger' : 'success' }}" title="Toggle Active/Suspended">
                                        <i class="fa-solid fa-power-off"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-users fa-3x opacity-25 mb-3"></i>
                            <p class="mb-0">No farmers found matching criteria.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($customers->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $customers->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
