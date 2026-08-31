@extends('layouts.admin')

@section('title', 'Edit User: ' . $user->name . ' — AgriRent Pro Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light border mb-2"><i class="fa-solid fa-arrow-left me-1"></i> Back to Users List</a>
        <h3 class="fw-extrabold text-dark mb-0">Edit User Account: {{ $user->name }}</h3>
        <p class="text-muted small mb-0">Modify role privileges, location, contact, and account credentials.</p>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white" style="max-width: 900px;">
    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-id-card text-success me-2"></i> 1. Account Credentials & Role</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Phone Number</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Reset Password (Leave blank to keep current)</label>
                <input type="password" name="password" class="form-control" placeholder="Optional new password">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">System Role</label>
                <select name="role" class="form-select" required>
                    <option value="customer" {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>Farmer / Customer</option>
                    <option value="owner" {{ old('role', $user->role) === 'owner' ? 'selected' : '' }}>Equipment Partner Owner</option>
                    <option value="staff" {{ old('role', $user->role) === 'staff' ? 'selected' : '' }}>Operations Staff / Pilot</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator</option>
                    <option value="super_admin" {{ old('role', $user->role) === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                </select>
            </div>
        </div>

        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-location-dot text-danger me-2"></i> 2. Agricultural Region & Location</h5>
        <div class="row g-3 mb-4">
            <div class="col-12">
                <label class="form-label small fw-semibold text-muted">Full Street / Farm Address</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Village / Town</label>
                <input type="text" name="village" class="form-control" value="{{ old('village', $user->village) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">Taluk / Sub-District</label>
                <input type="text" name="taluk" class="form-control" value="{{ old('taluk', $user->taluk) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold text-muted">District</label>
                <input type="text" name="district" class="form-control" value="{{ old('district', $user->district) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">State</label>
                <input type="text" name="state" class="form-control" value="{{ old('state', $user->state ?? 'Tamil Nadu') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Pincode</label>
                <input type="text" name="pincode" class="form-control" value="{{ old('pincode', $user->pincode) }}">
            </div>
        </div>

        <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-sliders text-primary me-2"></i> 3. Account Status & Verification</h5>
        <div class="row g-3 mb-4">
            <div class="col-md-6">
                <label class="form-label small fw-semibold text-muted">Account Status</label>
                <select name="status" class="form-select" required>
                    <option value="active" {{ old('status', $user->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $user->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="suspended" {{ old('status', $user->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-center mt-4">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_verified" value="1" id="kycSwitch" {{ $user->is_verified ? 'checked' : '' }}>
                    <label class="form-check-label fw-bold text-dark" for="kycSwitch">Mark KYC & Phone as Verified</label>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('admin.users.index') }}" class="btn btn-light border">Cancel</a>
            <button type="submit" class="btn btn-agri-primary px-4">
                <i class="fa-solid fa-floppy-disk me-1"></i> Update User Account
            </button>
        </div>
    </form>
</div>
@endsection
