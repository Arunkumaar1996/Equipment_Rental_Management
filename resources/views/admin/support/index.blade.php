@extends('layouts.admin')

@section('title', 'Support Tickets — AgriRent Pro')
@section('page_title', 'Farmer Support & Field Issues')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Support Tickets Management</h5>
            <p class="text-muted small mb-0">Help desk requests, breakdown issues, and farmer queries</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light small text-muted text-uppercase">
                <tr>
                    <th>Ticket #</th>
                    <th>Farmer</th>
                    <th>Subject</th>
                    <th>Equipment / Booking</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tickets as $t)
                    <tr>
                        <td class="fw-bold text-dark">{{ $t->ticket_number }}</td>
                        <td>
                            <div class="fw-bold text-dark small">{{ $t->customer->name }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $t->customer->phone }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark small">{{ $t->subject }}</div>
                        </td>
                        <td>
                            <div class="small text-muted">{{ $t->equipment->name ?? ($t->booking->booking_number ?? 'General Query') }}</div>
                        </td>
                        <td>
                            <span class="badge bg-{{ in_array($t->priority, ['high', 'urgent']) ? 'danger' : 'warning text-dark' }} text-uppercase" style="font-size: 0.68rem;">
                                {{ $t->priority }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $t->status === 'resolved' ? 'success' : 'primary' }} text-uppercase" style="font-size: 0.68rem;">
                                {{ $t->status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.support.show', $t->id) }}" class="btn btn-sm btn-outline-secondary" style="font-size: 0.75rem;">
                                View & Reply
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No support tickets found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tickets->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">
            {{ $tickets->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
