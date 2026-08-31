@extends('layouts.admin')

@section('title', 'Security Audit Trail — AgriRent Pro')
@section('page_title', 'Security & System Audit Trail')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Security & Operational Audit Logs</h5>
            <p class="text-muted small mb-0">Immutable record of logins, equipment state mutations, payments, and approvals</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light small text-muted text-uppercase">
                <tr>
                    <th>Timestamp</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>Module</th>
                    <th>Record ID</th>
                    <th>IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $l)
                    <tr>
                        <td class="small text-muted">{{ $l->created_at->format('d M Y, h:i:s A') }}</td>
                        <td>
                            <div class="fw-bold text-dark small">{{ $l->user->name ?? 'System / Anonymous' }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border text-uppercase">{{ str_replace('_', ' ', $l->action) }}</span>
                        </td>
                        <td><span class="badge bg-primary text-uppercase">{{ $l->module }}</span></td>
                        <td>#{{ $l->record_id ?? '--' }}</td>
                        <td class="small text-muted font-monospace">{{ $l->ip_address }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No audit logs recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($logs->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">
            {{ $logs->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
