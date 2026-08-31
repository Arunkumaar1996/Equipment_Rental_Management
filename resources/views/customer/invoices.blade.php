@extends('layouts.app')

@section('title', 'My Invoices — AgriRent Pro')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Invoices & Billing</h3>
            <p class="text-muted small mb-0">Download receipts and view itemized rental statements</p>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-muted small text-uppercase">
                    <tr>
                        <th class="ps-4">Invoice #</th>
                        <th>Equipment</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                        <th>Paid</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-bold text-dark">{{ $inv->invoice_number }}</span>
                            </td>
                            <td>
                                <span class="fw-semibold text-dark">{{ $inv->booking->equipment->name ?? 'Agri Machine' }}</span>
                            </td>
                            <td>
                                <span class="small text-muted">{{ $inv->created_at->format('d M Y') }}</span>
                            </td>
                            <td>
                                <span class="fw-bold text-dark">₹{{ number_format($inv->total_amount, 2) }}</span>
                            </td>
                            <td>
                                <span class="fw-semibold text-success">₹{{ number_format($inv->paid_amount, 2) }}</span>
                            </td>
                            <td>
                                <span class="badge bg-{{ $inv->status === 'paid' ? 'success' : 'warning text-dark' }} text-uppercase">
                                    {{ $inv->status }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('customer.invoices.show', $inv->id) }}" class="btn btn-outline-secondary btn-sm">
                                    <i class="fa-solid fa-eye me-1"></i> View Receipt
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-file-invoice fa-2x mb-2 opacity-50"></i>
                                <p class="mb-0">No invoices recorded yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
