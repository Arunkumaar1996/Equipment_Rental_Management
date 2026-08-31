@extends('layouts.app')

@section('title', 'My Profile — AgriRent Pro')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="fw-bold mb-0 text-success"><i class="fa-solid fa-user-gear me-2"></i> Account Profile & Address</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Full Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Email Address (Read Only)</label>
                                <input type="email" class="form-control bg-light" value="{{ $user->email }}" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Mobile Number</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Account Role</label>
                                <input type="text" class="form-control bg-light text-uppercase fw-bold text-success" value="{{ $user->role }}" readonly>
                            </div>

                            <div class="col-12"><hr class="my-2"></div>
                            <div class="col-12"><h6 class="fw-bold text-dark">Address & Location Details</h6></div>

                            <div class="col-md-12">
                                <label class="form-label small fw-semibold text-muted">Farm / Street Address</label>
                                <input type="text" name="address" class="form-control" value="{{ old('address', $user->address) }}" placeholder="Survey No, Main Road">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Village / Town</label>
                                <input type="text" name="village" class="form-control" value="{{ old('village', $user->village) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">District</label>
                                <input type="text" name="district" class="form-control" value="{{ old('district', $user->district) }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label small fw-semibold text-muted">Pincode</label>
                                <input type="text" name="pincode" class="form-control" value="{{ old('pincode', $user->pincode) }}">
                            </div>

                            <div class="col-12"><hr class="my-2"></div>
                            <div class="col-12"><h6 class="fw-bold text-dark">Change Password (Leave blank to keep current)</h6></div>

                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">New Password</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-muted">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••">
                            </div>

                            <div class="col-12 text-end mt-4">
                                <button type="submit" class="btn btn-agri-primary px-4">
                                    <i class="fa-solid fa-floppy-disk me-1"></i> Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
