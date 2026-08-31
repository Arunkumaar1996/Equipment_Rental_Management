@extends('layouts.admin')

@section('title', 'Equipment Fleet Management — AgriRent Pro')
@section('page_title', 'Agricultural Equipment Fleet')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <!-- Header & Actions -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Machinery & Implement Inventory</h5>
            <p class="text-muted small mb-0">Manage 2WD/4WD Tractors, Harvesters, Spraying Drones & Implements</p>
        </div>
        <a href="{{ route('admin.equipment.create') }}" class="btn btn-agri-primary btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Add New Equipment
        </a>
    </div>

    <!-- Search & Filter Bar -->
    <form action="{{ route('admin.equipment.index') }}" method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="text" name="q" class="form-control form-control-sm bg-light" placeholder="Search Code, Name, Brand, Plate No..." value="{{ request('q') }}">
        </div>
        <div class="col-md-3">
            <select name="category_id" class="form-select form-select-sm bg-light">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select form-select-sm bg-light">
                <option value="">All Statuses</option>
                <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                <option value="on_rent" {{ request('status') === 'on_rent' ? 'selected' : '' }}>On Rent</option>
                <option value="maintenance" {{ request('status') === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                <option value="reserved" {{ request('status') === 'reserved' ? 'selected' : '' }}>Reserved</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-dark btn-sm w-100"><i class="fa-solid fa-filter me-1"></i> Filter</button>
        </div>
    </form>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light small text-muted text-uppercase">
                <tr>
                    <th>Code & Machine</th>
                    <th>Category</th>
                    <th>Power & Fuel</th>
                    <th>Daily Rate</th>
                    <th>Meter</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipmentList as $eq)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $eq->image_url }}" alt="{{ $eq->name }}" class="rounded-2" style="width: 55px; height: 42px; object-fit: cover;">
                                <div>
                                    <div class="fw-bold text-dark small">{{ $eq->name }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $eq->equipment_code }} • {{ $eq->brand }} {{ $eq->model }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $eq->category->name ?? 'General' }}</td>
                        <td>
                            <div class="small fw-semibold">{{ $eq->hp_power ? $eq->hp_power . ' HP' : 'Implement' }}</div>
                            <div class="text-muted" style="font-size: 0.7rem;">{{ $eq->fuel_type }}</div>
                        </td>
                        <td>
                            <span class="fw-bold text-success">₹{{ number_format($eq->pricing->daily_rate ?? 0) }}</span>
                            <span class="text-muted" style="font-size: 0.7rem;">/day</span>
                        </td>
                        <td>{{ number_format($eq->meter_reading, 1) }} hrs</td>
                        <td>
                            <span class="badge bg-{{ $eq->status === 'available' ? 'success' : ($eq->status === 'on_rent' ? 'primary' : 'danger') }} text-uppercase" style="font-size: 0.68rem;">
                                {{ str_replace('_', ' ', $eq->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('equipment.show', $eq->slug) }}" class="btn btn-outline-secondary" target="_blank" title="View Public Page">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.equipment.edit', $eq->id) }}" class="btn btn-outline-primary" title="Edit Equipment">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.equipment.destroy', $eq->id) }}" method="POST" onsubmit="return confirm('Move this equipment to trash?');" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Delete">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">No equipment found matching the criteria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($equipmentList->hasPages())
        <div class="p-3 border-top d-flex justify-content-center">
            {{ $equipmentList->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
