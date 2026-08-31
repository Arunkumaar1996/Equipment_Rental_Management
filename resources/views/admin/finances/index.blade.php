@extends('layouts.admin')

@section('title', 'Financials & Invoices Ledger — AgriRent Pro Admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-extrabold text-dark mb-0">💰 Financials, Invoices & Deposits Ledger</h3>
        <p class="text-muted small mb-0">Track all customer invoices, UPI/cash payment receipts, security deposit holds, and refunds.</p>
    </div>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Total Invoiced</div>
            <div class="stat-value text-dark">₹{{ number_format($stats['total_invoiced']) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Collected Revenue</div>
            <div class="stat-value text-success">₹{{ number_format($stats['total_collected']) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Outstanding Receivables</div>
            <div class="stat-value text-danger">₹{{ number_format($stats['total_outstanding']) }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="text-muted small">Deposits in Escrow</div>
            <div class="stat-value text-warning">₹{{ number_format($stats['security_deposits_held']) }}</div>
        </div>
    </div>
</div>

<!-- Financial Tabs -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white mb-4">
    <div class="card-header bg-white border-bottom p-3">
        <ul class="nav nav-pills card-header-pills">
            <li class="nav-item">
                <a class="nav-link active" data-bs-toggle="pill" href="#invoicesTab">
                    <i class="fa-solid fa-file-invoice me-1"></i> Invoices ({{ $invoices->total() }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="pill" href="#paymentsTab">
                    <i class="fa-solid fa-money-bill-wave me-1"></i> Payment Receipts ({{ $payments->total() }})
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="pill" href="#refundsTab">
                    <i class="fa-solid fa-arrow-rotate-left me-1"></i> Deposit Refunds ({{ $refunds->total() }})
                </a>
            </li>
        </ul>
    </div>

    <div class="tab-content">
        <!-- Invoices Table -->
        <div class="tab-pane fade show active" id="invoicesTab">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Invoice #</th>
                            <th>Farmer</th>
                            <th>Equipment Rented</th>
                            <th>Total Amount</th>
                            <th>Paid</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($invoices as $inv)
                            <tr>
                                <td class="ps-4 font-monospace fw-bold text-success">{{ $inv->invoice_number }}</td>
                                <td>{{ $inv->customer->name ?? 'Farmer' }}</td>
                                <td>{{ $inv->booking->equipment->name ?? 'Fleet Item' }}</td>
                                <td class="fw-bold">₹{{ number_format($inv->total_amount, 2) }}</td>
                                <td class="text-success fw-semibold">₹{{ number_format($inv->paid_amount, 2) }}</td>
                                <td class="text-danger fw-semibold">₹{{ number_format($inv->balance_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $inv->status === 'paid' ? 'success' : ($inv->status === 'partial' ? 'warning text-dark' : 'danger') }}">
                                        {{ ucfirst($inv->status) }}
                                    </span>
                                </td>
                                <td class="pe-4 text-end small text-muted">{{ $inv->invoice_date ? $inv->invoice_date->format('d M Y') : ($inv->created_at ? $inv->created_at->format('d M Y') : 'Today') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center py-4 text-muted">No invoices found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($invoices->hasPages())
                <div class="card-footer bg-white border-0 py-3">
                    {{ $invoices->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </div>

        <!-- Payments Table -->
        <div class="tab-pane fade" id="paymentsTab">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Receipt #</th>
                            <th>Farmer</th>
                            <th>Invoice Ref</th>
                            <th>Amount</th>
                            <th>Method</th>
                            <th>Txn Reference</th>
                            <th class="pe-4 text-end">Received Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($payments as $p)
                            <tr>
                                <td class="ps-4 font-monospace fw-bold">{{ $p->payment_number }}</td>
                                <td>{{ $p->customer->name ?? 'Farmer' }}</td>
                                <td>{{ $p->invoice->invoice_number ?? '--' }}</td>
                                <td class="fw-bold text-success">₹{{ number_format($p->amount, 2) }}</td>
                                <td><span class="badge bg-light text-dark border">{{ strtoupper($p->payment_method) }}</span></td>
                                <td class="small font-monospace text-muted">{{ $p->transaction_reference ?? 'DIRECT-CASH' }}</td>
                                <td class="pe-4 text-end small text-muted">{{ $p->payment_date ? $p->payment_date->format('d M Y, h:i A') : ($p->created_at ? $p->created_at->format('d M Y') : 'Today') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center py-4 text-muted">No payments recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Refunds Table -->
        <div class="tab-pane fade" id="refundsTab">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Refund #</th>
                            <th>Farmer</th>
                            <th>Amount Refunded</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($refunds as $rf)
                            <tr>
                                <td class="ps-4 font-monospace fw-bold text-danger">{{ $rf->refund_number }}</td>
                                <td>{{ $rf->customer->name ?? 'Farmer' }}</td>
                                <td class="fw-bold text-success">₹{{ number_format($rf->amount, 2) }}</td>
                                <td class="small text-muted">{{ $rf->refund_reason }}</td>
                                <td><span class="badge bg-success">{{ ucfirst($rf->status) }}</span></td>
                                <td class="pe-4 text-end small text-muted">{{ $rf->refund_date ? $rf->refund_date->format('d M Y') : ($rf->created_at ? $rf->created_at->format('d M Y') : 'Today') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center py-4 text-muted">No deposit refunds recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
