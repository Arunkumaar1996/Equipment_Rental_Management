@extends('layouts.admin')

@section('title', 'Partner Settlement: ' . $owner->name . ' — AgriRent Pro Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('admin.owners.index') }}" class="btn btn-sm btn-light border mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Back to Partners</a>
        <h3 class="fw-extrabold text-dark mb-0">{{ $owner->name }} — Fleet Settlement</h3>
        <span class="badge bg-warning text-dark">Partner ID: #OWN-{{ str_pad($owner->id, 4, '0', STR_PAD_LEFT) }}</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <!-- Settlement Balance Box -->
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h5 class="fw-bold mb-3 text-dark">Settlement Account</h5>
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">Gross Fleet Revenue:</span>
                <span class="fw-bold">₹{{ number_format($grossEarnings) }}</span>
            </div>
            <div class="d-flex justify-content-between small mb-2">
                <span class="text-muted">Platform Fee (15%):</span>
                <span class="fw-bold text-danger">-₹{{ number_format($platformCut) }}</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-bold text-dark">Net Payable to Partner:</span>
                <span class="h4 fw-extrabold text-success mb-0">₹{{ number_format($netPayable) }}</span>
            </div>

            <!-- Record Payout Form -->
            <h6 class="fw-bold text-dark mt-4 mb-2">Record Partner Payout</h6>
            <form action="{{ route('admin.owners.payout', $owner->id) }}" method="POST">
                @csrf
                <div class="mb-2">
                    <label class="form-label small fw-semibold text-muted">Payout Amount (₹)</label>
                    <input type="number" name="amount" class="form-control form-control-sm" value="{{ $netPayable > 0 ? $netPayable : 5000 }}" required>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold text-muted">Payment Channel</label>
                    <select name="payment_method" class="form-select form-select-sm">
                        <option value="bank_transfer" selected>NEFT / RTGS Bank Transfer</option>
                        <option value="upi">UPI / Instant Transfer</option>
                        <option value="cheque">Cheque</option>
                        <option value="cash">Cash</option>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold text-muted">Bank Reference / UTR Number</label>
                    <input type="text" name="reference_number" class="form-control form-control-sm" placeholder="e.g. UTR-20260901-8899" required>
                </div>
                <div class="d-grid mt-3">
                    <button type="submit" class="btn btn-sm btn-agri-primary">
                        <i class="fa-solid fa-check me-1"></i> Disburse & Record Settlement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
            <h5 class="fw-bold mb-3 text-dark">Listed Fleet Machinery ({{ $owner->ownedEquipment->count() }})</h5>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>Machine</th>
                            <th>Category</th>
                            <th>Daily Rate</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($owner->ownedEquipment as $eq)
                            <tr>
                                <td class="fw-bold">{{ $eq->name }} ({{ $eq->equipment_code }})</td>
                                <td>{{ $eq->category->name ?? 'Fleet' }}</td>
                                <td class="fw-bold text-success">₹{{ number_format($eq->pricing->daily_rate ?? 0) }}/day</td>
                                <td><span class="badge bg-{{ $eq->status === 'available' ? 'success' : 'warning text-dark' }}">{{ ucfirst($eq->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">No machinery listed yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
