@extends('layouts.admin')

@section('title', 'Equipment Partner Owners & Payouts — AgriRent Pro Admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-extrabold text-dark mb-0">🚜 Partner Equipment Owners & Payouts</h3>
        <p class="text-muted small mb-0">Manage machinery fleet owners, commission revenue splits (85% Partner / 15% Platform), and payout settlements.</p>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Partner Owners</div>
            <div class="stat-value text-dark">{{ $stats['total_owners'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Partner Machines</div>
            <div class="stat-value text-primary">{{ $stats['total_partner_machines'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Gross Rental Revenue</div>
            <div class="stat-value text-success">₹{{ number_format($stats['gross_rental_revenue']) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Platform Cut (15%)</div>
            <div class="stat-value text-warning">₹{{ number_format($stats['platform_commission']) }}</div>
        </div>
    </div>
</div>

<!-- Owners Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Partner Name</th>
                    <th>Contact Phone / Email</th>
                    <th>Fleet Machinery</th>
                    <th>Commission Split</th>
                    <th>Status</th>
                    <th class="pe-4 text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($owners as $o)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-warning text-dark d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                    {{ strtoupper(substr($o->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $o->name }}</div>
                                    <div class="small text-muted">ID: #OWN-{{ str_pad($o->id, 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="small fw-semibold text-dark">{{ $o->phone }}</div>
                            <div class="small text-muted">{{ $o->email }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $o->owned_equipment_count }} Listed Units</span>
                        </td>
                        <td>
                            <span class="badge bg-success bg-opacity-10 text-success fw-bold">85% Owner / 15% Platform</span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $o->status === 'active' ? 'success' : 'danger' }}">
                                {{ ucfirst($o->status) }}
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <a href="{{ route('admin.owners.show', $o->id) }}" class="btn btn-sm btn-agri-primary">
                                <i class="fa-solid fa-money-bill-transfer me-1"></i> View & Settle Payout
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <p class="mb-0">No partner owners found.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($owners->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $owners->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
