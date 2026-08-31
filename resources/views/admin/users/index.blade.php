@extends('layouts.admin')

@section('title', 'User Management System (CRUD) — AgriRent Pro Admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-extrabold text-dark mb-0">👥 User & Staff Management System</h3>
        <p class="text-muted small mb-0">Create, manage, verify, and control roles for Administrators, Operations Staff, Fleet Owners, and Farmers.</p>
    </div>
    <a href="{{ route('admin.users.create') }}" class="btn btn-agri-primary btn-sm">
        <i class="fa-solid fa-user-plus me-1"></i> Add New User Account
    </a>
</div>

<!-- Stats Row -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="text-muted small">Total Users</div>
            <div class="stat-value text-dark">{{ $stats['total_users'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="text-muted small">Super Admins / Admins</div>
            <div class="stat-value text-danger">{{ $stats['admins_count'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="text-muted small">Staff & Operators</div>
            <div class="stat-value text-primary">{{ $stats['staff_count'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="text-muted small">Fleet Owners</div>
            <div class="stat-value text-warning">{{ $stats['owners_count'] }}</div>
        </div>
    </div>
    <div class="col-6 col-md">
        <div class="stat-card">
            <div class="text-muted small">Farmers / Customers</div>
            <div class="stat-value text-success">{{ $stats['customers_count'] }}</div>
        </div>
    </div>
</div>

<!-- Search & Filter Bar -->
<div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
    <form action="{{ route('admin.users.index') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light"><i class="fa-solid fa-magnifying-glass"></i></span>
                <input type="text" name="q" class="form-control" placeholder="Search by name, email, phone, location..." value="{{ $search }}">
            </div>
        </div>
        <div class="col-md-3">
            <select name="role" class="form-select form-select-sm">
                <option value="">All User Roles</option>
                <option value="super_admin" {{ $role === 'super_admin' ? 'selected' : '' }}>Super Admin</option>
                <option value="admin" {{ $role === 'admin' ? 'selected' : '' }}>Administrator</option>
                <option value="staff" {{ $role === 'staff' ? 'selected' : '' }}>Operations Staff</option>
                <option value="owner" {{ $role === 'owner' ? 'selected' : '' }}>Equipment Partner Owner</option>
                <option value="customer" {{ $role === 'customer' ? 'selected' : '' }}>Farmer / Customer</option>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active</option>
                <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-agri-primary w-100">Filter</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-light">Reset</a>
        </div>
    </form>
</div>

<!-- Users Table -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">User Details</th>
                    <th>Role</th>
                    <th>Phone & Location</th>
                    <th>KYC Verified</th>
                    <th>Status</th>
                    <th>Registered</th>
                    <th class="pe-4 text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white shadow-sm"
                                     style="width: 40px; height: 40px; background: {{ $u->role === 'super_admin' ? '#ef4444' : ($u->role === 'admin' ? '#6366f1' : ($u->role === 'owner' ? '#f59e0b' : ($u->role === 'staff' ? '#0ea5e9' : '#15803d'))) }};">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-bold text-dark">{{ $u->name }}</div>
                                    <div class="small text-muted">{{ $u->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            @php
                                $roleBadges = [
                                    'super_admin' => 'bg-danger text-white',
                                    'admin' => 'bg-primary text-white',
                                    'staff' => 'bg-info text-dark',
                                    'owner' => 'bg-warning text-dark',
                                    'customer' => 'bg-success text-white'
                                ];
                            @endphp
                            <span class="badge {{ $roleBadges[$u->role] ?? 'bg-secondary' }} text-uppercase" style="font-size: 0.72rem;">
                                {{ str_replace('_', ' ', $u->role) }}
                            </span>
                        </td>
                        <td>
                            <div class="small fw-semibold text-dark">{{ $u->phone }}</div>
                            <div class="small text-muted">{{ $u->village ?? $u->district ?? 'Tamil Nadu / Karnataka' }}</div>
                        </td>
                        <td>
                            @if($u->is_verified)
                                <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i> Verified</span>
                            @else
                                <span class="badge bg-light text-muted border">Unverified</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $u->status === 'active' ? 'success' : ($u->status === 'suspended' ? 'danger' : 'secondary') }}">
                                {{ ucfirst($u->status) }}
                            </span>
                        </td>
                        <td class="small text-muted">
                            {{ $u->created_at ? $u->created_at->format('d M Y') : 'N/A' }}
                        </td>
                        <td class="pe-4 text-end">
                            <div class="d-flex justify-content-end gap-1">
                                <a href="{{ route('admin.users.edit', $u->id) }}" class="btn btn-sm btn-light border text-primary" title="Edit User">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('admin.users.toggle_status', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Toggle status for this user?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-light border text-{{ $u->status === 'active' ? 'warning' : 'success' }}" title="Toggle Active/Suspended">
                                        <i class="fa-solid fa-power-off"></i>
                                    </button>
                                </form>
                                @if($u->id !== Auth::id())
                                    <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Permanently delete user {{ $u->name }}? This action cannot be undone.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border text-danger" title="Delete User">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-user-slash fa-3x opacity-25 mb-3"></i>
                            <p class="mb-0">No users found matching query.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
