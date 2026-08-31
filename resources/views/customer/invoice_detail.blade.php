@extends('layouts.app')

@section('title', 'Invoice ' . $invoice->invoice_number)

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="{{ route('customer.invoices') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i> Back to Invoices
                </a>
                <button onclick="window.print()" class="btn btn-agri-primary btn-sm">
                    <i class="fa-solid fa-print me-1"></i> Print Invoice / Receipt
                </button>
            </div>

            <!-- Tax Invoice Printable Sheet -->
            <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-start border-bottom pb-4 mb-4">
                    <div>
                        <div class="brand-logo fs-3 mb-1">
                            <i class="fa-solid fa-tractor text-warning"></i>
                            <span>AgriRent <span style="color: var(--agri-accent);">Pro</span></span>
                        </div>
                        <div class="small text-muted">Agricultural Equipment Fleet & Rental Services</div>
                        <div class="small text-muted">GSTIN: 29AABCA1234F1Z5 • Mandya Agri Hub, Karnataka</div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-light text-dark border fs-6 mb-2">TAX INVOICE</span>
                        <div class="fw-bold text-dark fs-5">{{ $invoice->invoice_number }}</div>
                        <div class="small text-muted">Date: {{ $invoice->created_at->format('d M Y') }}</div>
                    </div>
                </div>

                <!-- Billed To -->
                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <div class="small text-muted fw-bold">BILLED TO:</div>
                        <div class="fw-bold text-dark">{{ $invoice->customer->name }}</div>
                        <div class="small text-muted">{{ $invoice->customer->phone }}</div>
                        <div class="small text-muted">{{ $invoice->customer->address ?? 'Farm Address, Mandya' }}</div>
                    </div>
                    <div class="col-6 text-end">
                        <div class="small text-muted fw-bold">BOOKING REFERENCE:</div>
                        <div class="fw-bold text-success">{{ $invoice->booking->booking_number ?? 'Direct' }}</div>
                        <div class="small text-muted">Payment Status: <span class="badge bg-{{ $invoice->status === 'paid' ? 'success' : 'danger' }}">{{ strtoupper($invoice->status) }}</span></div>
                    </div>
                </div>

                <!-- Line Items Table -->
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead class="bg-light small text-uppercase">
                            <tr>
                                <th>Item Description</th>
                                <th class="text-center" style="width: 100px;">Qty</th>
                                <th class="text-end" style="width: 130px;">Unit Rate</th>
                                <th class="text-end" style="width: 130px;">Total (INR)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice->items as $item)
                                <tr>
                                    <td>{{ $item->description }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">₹{{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-end fw-semibold">₹{{ number_format($item->total, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="3" class="text-end fw-bold">Subtotal:</td>
                                <td class="text-end fw-bold">₹{{ number_format($invoice->subtotal, 2) }}</td>
                            </tr>
                            @if($invoice->tax_amount > 0)
                                <tr>
                                    <td colspan="3" class="text-end">GST Tax (18%):</td>
                                    <td class="text-end">₹{{ number_format($invoice->tax_amount, 2) }}</td>
                                </tr>
                            @endif
                            <tr class="table-success">
                                <td colspan="3" class="text-end fw-extrabold fs-6">Grand Total:</td>
                                <td class="text-end fw-extrabold fs-6 text-success">₹{{ number_format($invoice->total_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end text-success fw-bold">Paid Amount:</td>
                                <td class="text-end text-success fw-bold">₹{{ number_format($invoice->paid_amount, 2) }}</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end text-danger fw-bold">Balance Outstanding:</td>
                                <td class="text-end text-danger fw-bold">₹{{ number_format($invoice->balance_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="border-top pt-3 text-center small text-muted">
                    This is a computer-generated digital tax invoice issued by AgriRent Pro. Thank you for empowering agriculture with clean machinery!
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
