@extends('layouts.app')

@section('title', 'Login — AgriRent Pro')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-success text-white text-center py-4 border-0" style="background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
                    <i class="fa-solid fa-tractor fa-2x mb-2 text-warning"></i>
                    <h4 class="fw-bold mb-1">Welcome to AgriRent Pro</h4>
                    <p class="small mb-0 text-white-50">Agricultural Equipment Rental Platform</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold small text-muted">Email Address</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-envelope"></i></span>
                                <input id="email" type="email" class="form-control bg-light border-start-0 ps-0 @error('email') is-invalid @enderror" name="email" value="{{ old('email', 'customer@agrirent.com') }}" required autocomplete="email" autofocus placeholder="farmer@example.com">
                            </div>
                            @error('email')
                                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold small text-muted">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-lock"></i></span>
                                <input id="password" type="password" class="form-control bg-light border-start-0 ps-0 @error('password') is-invalid @enderror" name="password" value="password" required autocomplete="current-password" placeholder="••••••••">
                            </div>
                            @error('password')
                                <span class="invalid-feedback d-block" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="mb-4 d-flex justify-content-between align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                                <label class="form-check-label small" for="remember">Remember me</label>
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-agri-primary py-2 fs-6">
                                <i class="fa-solid fa-arrow-right-to-bracket me-1"></i> Sign In
                            </button>
                        </div>
                    </form>

                    <!-- Quick Demo Accounts Switcher -->
                    <div class="mt-4 pt-3 border-top text-center">
                        <div class="badge bg-light text-muted border mb-3 text-uppercase">1-Click Quick Demo Logins</div>
                        <div class="row g-2">
                            <div class="col-6">
                                <a href="{{ route('quick.login', 'customer') }}" class="btn btn-outline-success btn-sm w-100 py-2 d-flex flex-column align-items-center">
                                    <i class="fa-solid fa-user mb-1"></i>
                                    <span class="fw-bold small">Farmer Kisan</span>
                                    <small class="text-muted" style="font-size: 0.65rem;">Customer</small>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('quick.login', 'owner') }}" class="btn btn-outline-warning btn-sm w-100 py-2 d-flex flex-column align-items-center">
                                    <i class="fa-solid fa-warehouse mb-1"></i>
                                    <span class="fw-bold small">Owner Ramesh</span>
                                    <small class="text-muted" style="font-size: 0.65rem;">Fleet Owner</small>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('quick.login', 'admin') }}" class="btn btn-outline-primary btn-sm w-100 py-2 d-flex flex-column align-items-center">
                                    <i class="fa-solid fa-user-shield mb-1"></i>
                                    <span class="fw-bold small">Super Admin</span>
                                    <small class="text-muted" style="font-size: 0.65rem;">Full Control</small>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('quick.login', 'staff') }}" class="btn btn-outline-info btn-sm w-100 py-2 d-flex flex-column align-items-center">
                                    <i class="fa-solid fa-id-badge mb-1"></i>
                                    <span class="fw-bold small">Field Staff Vijay</span>
                                    <small class="text-muted" style="font-size: 0.65rem;">Operator</small>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <span class="text-muted small">Don't have an account?</span>
                        <a href="{{ route('register') }}" class="fw-bold text-success text-decoration-none small ms-1">Register Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
