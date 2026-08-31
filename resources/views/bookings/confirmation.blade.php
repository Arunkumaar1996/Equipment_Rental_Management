@extends('layouts.app')

@section('title', 'Booking Submitted — ' . $booking->booking_number)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden text-center p-4 p-md-5 bg-white">
                <div class="rounded-circle bg-success text-white mx-auto d-flex align-items-center justify-content-center mb-3 shadow" style="width: 70px; height: 70px;">
                    <i class="fa-solid fa-check fs-2"></i>
                </div>
                <h3 class="fw-extrabold text-dark mb-1">Booking Request Received!</h3>
                <p class="text-muted mb-4">Your rental request has been placed and assigned a unique reference.</p>

                <div class="p-3 bg-light rounded-3 mb-4 text-start">
                    <div class="row g-2">
                        <div class="col-6">
                            <span class="small text-muted">Booking Reference:</span>
                            <div class="fw-bold text-success">{{ $booking->booking_number }}</div>
                        </div>
                        <div class="col-6 text-end">
                            <span class="small text-muted">Status:</span>
                            <div><span class="badge bg-warning text-dark text-uppercase">{{ $booking->booking_status }}</span></div>
                        </div>
                        <div class="col-12"><hr class="my-2"></div>
                        <div class="col-6">
                            <span class="small text-muted">Equipment:</span>
                            <div class="fw-bold text-dark">{{ $booking->equipment->name }}</div>
                        </div>
                        <div class="col-6 text-end">
                            <span class="small text-muted">Rental Schedule:</span>
                            <div class="fw-bold text-dark">{{ $booking->rental_start_date->format('d M') }} – {{ $booking->rental_end_date->format('d M Y') }}</div>
                        </div>
                        <div class="col-12"><hr class="my-2"></div>
                        <div class="col-6">
                            <span class="small text-muted">Total Estimated Amount:</span>
                            <div class="h5 fw-extrabold text-success mb-0">₹{{ number_format($booking->total_amount, 2) }}</div>
                        </div>
                        <div class="col-6 text-end">
                            <span class="small text-muted">Payment Status:</span>
                            <div><span class="badge bg-secondary text-uppercase">{{ $booking->payment_status }}</span></div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center">
                    <a href="{{ route('customer.bookings.show', $booking->id) }}" class="btn btn-agri-primary py-2 px-4">
                        <i class="fa-solid fa-eye me-1"></i> View Booking Details
                    </a>
                    <a href="{{ route('customer.dashboard') }}" class="btn btn-agri-outline py-2 px-4">
                        <i class="fa-solid fa-gauge me-1"></i> Go to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
