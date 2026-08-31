@extends('layouts.admin')

@section('title', 'Ticket #' . $ticket->ticket_number)
@section('page_title', 'Support Ticket: ' . $ticket->ticket_number)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1">{{ $ticket->subject }}</h5>
                    <div class="small text-muted">Created by <strong>{{ $ticket->customer->name }}</strong> ({{ $ticket->customer->phone }}) on {{ $ticket->created_at->format('d M Y, h:i A') }}</div>
                </div>
                <div class="text-end">
                    <span class="badge bg-{{ $ticket->status === 'resolved' ? 'success' : 'primary' }} fs-6 text-uppercase">{{ $ticket->status }}</span>
                </div>
            </div>

            <!-- Thread Messages -->
            <div class="py-2 mb-4" style="max-height: 400px; overflow-y: auto;">
                @foreach($ticket->messages as $msg)
                    <div class="p-3 rounded-3 mb-3 {{ $msg->user_id === Auth::id() ? 'bg-light-green ms-4 border border-success border-opacity-25' : 'bg-light me-4 border' }}">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-bold small text-dark">{{ $msg->user->name }} <span class="badge bg-secondary" style="font-size: 0.65rem;">{{ $msg->user->role }}</span></span>
                            <span class="small text-muted" style="font-size: 0.72rem;">{{ $msg->created_at->format('d M, h:i A') }}</span>
                        </div>
                        <p class="small text-secondary mb-0">{{ $msg->message }}</p>
                    </div>
                @endforeach
            </div>

            <!-- Reply Form -->
            <form action="{{ route('admin.support.reply', $ticket->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-muted">Reply Message to Farmer</label>
                    <textarea name="message" class="form-control" rows="3" placeholder="Type solution, instructions or updates..." required></textarea>
                </div>
                <div class="d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2">
                        <label class="small text-muted fw-semibold">Update Status:</label>
                        <select name="status" class="form-select form-select-sm" style="width: 150px;">
                            <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="waiting" {{ $ticket->status === 'waiting' ? 'selected' : '' }}>Waiting Farmer</option>
                            <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Resolved / Closed</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-agri-primary btn-sm px-4">
                        <i class="fa-solid fa-paper-plane me-1"></i> Send Reply
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
