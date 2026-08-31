@extends('layouts.app')

@section('title', 'Register — AgriRent Pro')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-success text-white text-center py-4 border-0" style="background: linear-gradient(135deg, #15803d 0%, #166534 100%);">
                    <i class="fa-solid fa-user-plus fa-2x mb-2 text-warning"></i>
                    <h4 class="fw-bold mb-1">Create an Account</h4>
                    <p class="small mb-0 text-white-50">Join India's Leading Agri Equipment Network</p>
                </div>
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <!-- Role Selection -->
                        <div class="mb-4 text-center">
                            <label class="form-label fw-bold small text-muted d-block">I WANT TO REGISTER AS</label>
                            <div class="btn-group w-100" role="group">
                                <input type="radio" class="btn-check" name="role" id="roleCustomer" value="customer" checked>
                                <label class="btn btn-outline-success py-2 fw-semibold" for="roleCustomer">
                                    <i class="fa-solid fa-user me-1"></i> Farmer / Customer
                                </label>

                                <input type="radio" class="btn-check" name="role" id="roleOwner" value="owner" {{ old('role') === 'owner' ? 'checked' : '' }}>
                                <label class="btn btn-outline-success py-2 fw-semibold" for="roleOwner">
                                    <i class="fa-solid fa-warehouse me-1"></i> Equipment Owner
                                </label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold small text-muted">Full Name / Farm Enterprise</label>
                            <input id="name" type="text" class="form-control bg-light @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" required placeholder="e.g. Ramesh Kumar">
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold small text-muted">Email Address</label>
                                <input id="email" type="email" class="form-control bg-light @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required placeholder="name@domain.com">
                                @error('email')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="phone" class="form-label fw-semibold small text-muted">Mobile Number</label>
                                <input id="phone" type="text" class="form-control bg-light @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required placeholder="+91 9876543210">
                                @error('phone')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            <div class="col-md-6">
                                <label for="district" class="form-label fw-semibold small text-muted">District</label>
                                <input id="district" type="text" class="form-control bg-light" name="district" value="{{ old('district', 'Mandya') }}" placeholder="District">
                            </div>
                            <div class="col-md-6">
                                <label for="state" class="form-label fw-semibold small text-muted">State</label>
                                <input id="state" type="text" class="form-control bg-light" name="state" value="{{ old('state', 'Karnataka') }}" placeholder="State">
                            </div>
                        </div>

                        <div class="row g-2 mb-4">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold small text-muted">Password</label>
                                <input id="password" type="password" class="form-control bg-light @error('password') is-invalid @enderror" name="password" required placeholder="••••••••">
                                @error('password')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password-confirm" class="form-label fw-semibold small text-muted">Confirm Password</label>
                                <input id="password-confirm" type="password" class="form-control bg-light" name="password_confirmation" required placeholder="••••••••">
                            </div>
                        </div>

                        <div class="d-grid mb-3">
                            <button type="submit" class="btn btn-agri-primary py-2 fs-6">
                                <i class="fa-solid fa-check me-1"></i> Complete Registration
                            </button>
                        </div>
                    </form>

                    <div class="text-center mt-4">
                        <span class="text-muted small">Already have an account?</span>
                        <a href="{{ route('login') }}" class="fw-bold text-success text-decoration-none small ms-1">Sign In</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
