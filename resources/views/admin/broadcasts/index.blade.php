@extends('layouts.admin')

@section('title', 'WhatsApp & SMS Agri Broadcasts — AgriRent Pro Admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-extrabold text-dark mb-0">📢 WhatsApp & SMS Agri Broadcasts Center</h3>
        <p class="text-muted small mb-0">Send instant weather warnings, pest outbreak advisories, government subsidy alerts, and promotional announcements to farmers.</p>
    </div>
</div>

<div class="row g-4">
    <!-- Left: Compose Broadcast -->
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-paper-plane text-success me-2"></i> Compose New Agri Broadcast</h5>
            <form action="{{ route('admin.broadcasts.send') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Broadcast Title / Campaign</label>
                    <input type="text" name="broadcast_title" class="form-control" placeholder="e.g. 🚨 Paddy Stem Borer Pest Warning" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Delivery Channel</label>
                    <select name="channel" class="form-select" required>
                        <option value="whatsapp" selected>WhatsApp Broadcast (Rich Cards & Media)</option>
                        <option value="sms">SMS Text Message</option>
                        <option value="in_app">In-App Notification Feed</option>
                        <option value="all">All Channels (Omnichannel Blast)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Target Audience</label>
                    <select name="target_audience" class="form-select" required>
                        <option value="all_farmers" selected>All Registered Farmers ({{ $totalRecipients }} Recipients)</option>
                        <option value="paddy_farmers">Paddy / Rice Farmers</option>
                        <option value="sugarcane_farmers">Sugarcane Cultivators</option>
                        <option value="drone_renters">Farmers who booked Drone Spraying</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Message Body</label>
                    <textarea name="message_body" class="form-control" rows="4" placeholder="Type your advisory message with recommendations, helpline contact, and booking discount..." required></textarea>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-agri-primary py-2">
                        <i class="fa-solid fa-bullhorn me-1"></i> Send Immediate Broadcast
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right: Broadcast Logs -->
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
            <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-clock-rotate-left text-muted me-2"></i> Recent Broadcast History</h5>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Campaign / Advisory</th>
                            <th>Channel</th>
                            <th>Audience</th>
                            <th>Recipients</th>
                            <th class="text-end">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pastBroadcasts as $pb)
                            <tr>
                                <td class="fw-bold text-dark">{{ $pb['title'] }}</td>
                                <td><span class="badge bg-success bg-opacity-10 text-success">{{ $pb['channel'] }}</span></td>
                                <td class="small text-muted">{{ $pb['audience'] }}</td>
                                <td class="small fw-bold">{{ $pb['recipient_count'] }}</td>
                                <td class="text-end"><span class="badge bg-success">{{ $pb['status'] }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
