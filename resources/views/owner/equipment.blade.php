@extends('layouts.admin')

@section('title', 'My Equipment Fleet — AgriRent Pro')
@section('page_title', 'My Equipment Fleet')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-0">Registered Agricultural Equipment</h5>
            <p class="text-muted small mb-0">Manage your tractors, rotavators, and implements listed on the platform</p>
        </div>
        <a href="{{ route('owner.equipment.create') }}" class="btn btn-agri-primary btn-sm">
            <i class="fa-solid fa-plus me-1"></i> Add Equipment
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light text-muted small text-uppercase">
                <tr>
                    <th>Machine</th>
                    <th>Category</th>
                    <th>Power</th>
                    <th>Daily Rate</th>
                    <th>Ownership Plan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($equipmentList as $eq)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $eq->image_url }}" alt="{{ $eq->name }}" class="rounded" style="width: 50px; height: 40px; object-fit: cover;">
                                <div>
                                    <div class="fw-bold text-dark">{{ $eq->name }}</div>
                                    <div class="small text-muted">{{ $eq->equipment_code }} • {{ $eq->brand }}</div>
                                </div>
                            </div>
                        </td>
                        <td>{{ $eq->category->name ?? 'General' }}</td>
                        <td>{{ $eq->hp_power }} HP</td>
                        <td class="fw-bold text-success">₹{{ number_format($eq->pricing->daily_rate ?? 0) }}</td>
                        <td><span class="badge bg-light text-dark border text-capitalize">{{ $eq->ownerships->first()->ownership_type ?? 'Rental' }}</span></td>
                        <td>
                            <span class="badge bg-{{ $eq->status === 'available' ? 'success' : 'primary' }} text-uppercase">
                                {{ str_replace('_', ' ', $eq->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <p class="mb-0">No equipment registered yet.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
