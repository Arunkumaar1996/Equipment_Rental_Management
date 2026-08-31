@extends('layouts.admin')

@section('title', 'Create User Account — AgriRent Pro Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light border mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Back to Users List</a>
        <h3 class="fw-extrabold text-dark mb-0">Add New User / Staff Account</h3>
        <p class="text-muted small mb-0">Create a new system user with assigned roles and permissions.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white" style="max-width: 900px;">
    <form action="{{ route('admin.users.store') }}" method="POST">
        @csrf

        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-id-card text-success me-2"></i> 1. Account Credentials & Role</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. Anand Kumar" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Email Address</label>
                <input type="email" name="email" class="form-control" placeholder="anand@example.com" value="{{ old('email') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Phone Number</label>
                <input type="text" name="phone" class="form-control" placeholder="+91 98765 43210" value="{{ old('phone') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Initial Password</label>
                <input type="password" name="password" class="form-control" placeholder="Minimum 6 characters" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">System Role</label>
                <select name="role" class="form-select" required>
                    <option value="customer" {{ old('role') === 'customer' ? 'selected' : '' }}>Farmer / Customer</option>
                    <option value="owner" {{ old('role') === 'owner' ? 'selected' : '' }}>Equipment Partner Owner</option>
                    <option value="staff" {{ old('role') === 'staff' ? 'selected' : '' }}>Operations Staff / Pilot</option>
                    <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="super_admin" {{ old('role') === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                </select>
            </div>
        </div>

        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-location-dot text-danger me-2"></i> 2. Agricultural Region & Location</h5>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label small fw-semibold text-muted">Full Street / Farm Address</label>
                <input type="text" name="address" class="form-control" placeholder="Farm Road, Gate #2" value="{{ old('address') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Village / Town</label>
                <input type="text" name="village" class="form-control" placeholder="Alwarthirunagar" value="{{ old('village') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Taluk / Sub-District</label>
                <input type="text" name="taluk" class="form-control" placeholder="Valasaravakkam" value="{{ old('taluk') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">District</label>
                <input type="text" name="district" class="form-control" placeholder="Chennai" value="{{ old('district') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">State</label>
                <input type="text" name="state" class="form-control" value="{{ old('state', 'Tamil Nadu') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Pincode</label>
                <input type="text" name="pincode" class="form-control" placeholder="600087" value="{{ old('pincode') }}">
            </div>
        </div>

        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-sliders text-primary me-2"></i> 3. Account Status & Verification</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Account Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" selected>Active</option>
                    <option value="inactive">Inactive</option>
                    <option value="suspended">Suspended</option>
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-center mt-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_verified" value="1" id="kycSwitch" checked>
                    <label class="form-check-label fw-bold text-dark" for="kycSwitch">Mark KYC & Phone as Verified</label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light border">Cancel</a>
            <button type="submit" class="btn btn-agri-primary px-4">
                <i class="fa-solid fa-user-check me-1"></i> Create User Account
            </button>
        </div>
    </form>
</div>
@endsection
