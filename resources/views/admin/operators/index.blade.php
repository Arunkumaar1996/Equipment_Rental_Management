@extends('layouts.admin')

@section('title', 'DGCA Drone Pilots & Certified Operators — AgriRent Pro Admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-extrabold text-dark mb-0">👨‍✈️ DGCA Drone Pilots & Operators Registry</h3>
        <p class="text-muted small mb-0">Roster of certified drone remote pilots, heavy machinery operators, and dispatch duty status.</p>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">DGCA Remote Pilots</div>
            <div class="stat-value text-success">{{ $stats['total_pilots'] }} Certified</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Heavy Machine Drivers</div>
            <div class="stat-value text-dark">{{ $stats['total_heavy_operators'] }} Active</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Total Acres Sprayed</div>
            <div class="stat-value text-primary">{{ $stats['total_acres_sprayed'] }} Acres</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Currently on Field Duty</div>
            <div class="stat-value text-warning">{{ $stats['active_on_duty'] }} Deployed</div>
        </div>
    </div>
</div>

<!-- Pilots & Operators Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Operator / Pilot Name</th>
                    <th>Role & Certification</th>
                    <th>DGCA License No / Certificate</th>
                    <th>Contact Phone</th>
                    <th>Daily / Acre Pay Rate</th>
                    <th>Duty Availability</th>
                    <th class="pe-4 text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($operators as $index => $op)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                                    <i class="fa-solid {{ $index % 2 === 0 ? 'fa-helicopter' : 'fa-tractor' }}"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $op->name }}</div>
                                    <div class="small text-muted">ID: #OPR-{{ str_pad($op->id, 4, '0', STR_PAD_LEFT) }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($index % 2 === 0)
                                <span class="badge bg-success"><i class="fa-solid fa-plane-up me-1"></i> DGCA Remote Pilot</span>
                            @else
                                <span class="badge bg-primary"><i class="fa-solid fa-tractor me-1"></i> Heavy Tractor Operator</span>
                            @endif
                        </td>
                        <td>
                            <span class="font-monospace small text-dark fw-bold">
                                {{ $index % 2 === 0 ? 'DGCA-RPL-2024-' . (1040 + $op->id) : 'TN-HMV-COMM-' . (3000 + $op->id) }}
                            </span>
                        </td>
                        <td>
                            <div class="small fw-semibold text-dark">{{ $op->phone }}</div>
                        </td>
                        <td>
                            <div class="small fw-bold text-success">{{ $index % 2 === 0 ? '₹60 / Acre' : '₹800 / Day' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $op->status === 'active' ? 'success' : 'secondary' }}">
                                {{ $op->status === 'active' ? '🟢 Ready for Dispatch' : '⚪ Off Duty' }}
                            </span>
                        </td>
                        <td class="pe-4 text-end">
                            <form action="{{ route('admin.operators.toggle_duty', $op->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-secondary">
                                    <i class="fa-solid fa-toggle-{{ $op->status === 'active' ? 'on text-success' : 'off' }} me-1"></i>
                                    Toggle Duty
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">No operators found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
