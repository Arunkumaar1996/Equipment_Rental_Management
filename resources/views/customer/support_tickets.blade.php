@extends('layouts.app')

@section('title', 'Farmer Support Tickets — AgriRent Pro')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Support & Complaints</h3>
            <p class="text-muted small mb-0">Submit assistance requests or report equipment issues directly to fleet technicians</p>
        </div>
        <button class="btn btn-agri-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newTicketModal">
            <i class="fa-solid fa-plus me-1"></i> New Support Ticket
        </button>
    </div>

    <!-- Tickets List -->
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">Ticket #</th>
                        <th>Subject</th>
                        <th>Equipment / Booking</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Created Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $t)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $t->ticket_number }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $t->subject }}</div>
                            </td>
                            <td>
                                <div class="small text-muted">{{ $t->equipment->name ?? ($t->booking->booking_number ?? 'General Query') }}</div>
                            </td>
                            <td>
                                <span class="badge bg-{{ in_array($t->priority, ['high', 'urgent']) ? 'danger' : 'warning text-dark' }} text-uppercase">
                                    {{ $t->priority }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $t->status === 'resolved' ? 'success' : 'primary' }} text-uppercase">
                                    {{ $t->status }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $t->created_at->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-headset fa-2x mb-2 opacity-50"></i>
                                <p class="mb-0">No active support tickets found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- New Ticket Modal -->
<div class="modal fade" id="newTicketModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-success"><i class="fa-solid fa-headset me-2"></i> Submit Support Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('customer.support.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Subject / Issue Title</label>
                        <input type="text" name="subject" class="form-control" placeholder="e.g. Need technical guidance on hydraulic lever" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Related Booking / Equipment (Optional)</label>
                        <select name="booking_id" class="form-select">
                            <option value="">Select Booking (if applicable)</option>
                            @foreach($bookings as $b)
                                <option value="{{ $b->id }}">{{ $b->booking_number }} — {{ $b->equipment->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Priority Level</label>
                        <select name="priority" class="form-select" required>
                            <option value="low">Low (General Query)</option>
                            <option value="medium" selected>Medium (Need reply today)</option>
                            <option value="high">High (Field breakdown)</option>
                            <option value="urgent">Urgent (Emergency in field)</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Detailed Description</label>
                        <textarea name="message" class="form-control" rows="4" placeholder="Describe the issue or assistance required in detail..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-agri-primary px-4">Submit Ticket</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
