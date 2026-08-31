@extends('layouts.admin')

@section('title', 'Spare Parts Inventory — AgriRent Pro')
@section('page_title', 'Spare Parts & Consumables Inventory')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h5 class="fw-bold mb-1">Parts Inventory & Stock Thresholds</h5>
            <p class="text-muted small mb-0">Track stock quantities, low-stock warnings, and purchase/selling prices</p>
        </div>
        <button class="btn btn-agri-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newPartModal">
            <i class="fa-solid fa-plus me-1"></i> Add New Spare Part
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light small text-muted text-uppercase">
                <tr>
                    <th>Part Code</th>
                    <th>Part Name</th>
                    <th>Category</th>
                    <th>Stock Quantity</th>
                    <th>Min Threshold</th>
                    <th>Unit Price</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($parts as $p)
                    <tr>
                        <td class="fw-bold text-dark">{{ $p->part_code }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $p->part_name }}</div>
                            <div class="small text-muted">{{ $p->supplier_name }}</div>
                        </td>
                        <td><span class="badge bg-light text-dark border text-capitalize">{{ $p->category }}</span></td>
                        <td>
                            <span class="h6 fw-bold mb-0 text-{{ $p->isLowStock() ? 'danger' : 'success' }}">
                                {{ $p->stock_quantity }} {{ $p->unit }}
                            </span>
                        </td>
                        <td>{{ $p->min_stock_threshold }} {{ $p->unit }}</td>
                        <td class="fw-bold text-dark">₹{{ number_format($p->selling_price, 2) }}</td>
                        <td>
                            @if($p->isLowStock())
                                <span class="badge bg-danger text-uppercase"><i class="fa-solid fa-triangle-exclamation me-1"></i> Low Stock</span>
                            @else
                                <span class="badge bg-success text-uppercase">In Stock</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No spare parts in inventory.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Add Spare Part -->
<div class="modal fade" id="newPartModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-success"><i class="fa-solid fa-boxes-stacked me-2"></i> Add Spare Part to Stock</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.spare_parts.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Part Name</label>
                        <input type="text" name="part_name" class="form-control" placeholder="e.g. Hydraulic Filter HF-65" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Part Code</label>
                            <input type="text" name="part_code" class="form-control" value="SP-{{ rand(1000, 9999) }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Category</label>
                            <select name="category" class="form-select" required>
                                <option value="filters">Filters</option>
                                <option value="lubricants">Lubricants / Oils</option>
                                <option value="electrical">Electrical</option>
                                <option value="hydraulics">Hydraulics</option>
                                <option value="engine">Engine Parts</option>
                                <option value="general" selected>General / Blades</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Initial Stock Quantity</label>
                            <input type="number" name="stock_quantity" class="form-control" value="10" min="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Min Stock Alert Level</label>
                            <input type="number" name="min_stock_threshold" class="form-control" value="3" min="1" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Unit</label>
                            <select name="unit" class="form-select" required>
                                <option value="pcs" selected>Pcs</option>
                                <option value="liters">Liters</option>
                                <option value="sets">Sets</option>
                                <option value="meters">Meters</option>
                            </select>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Purchase Price (₹)</label>
                            <input type="number" name="purchase_price" class="form-control" value="500" required>
                        </div>
                        <div class="col-4">
                            <label class="form-label small fw-semibold">Selling / Bill Price (₹)</label>
                            <input type="number" name="selling_price" class="form-control" value="750" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Supplier Name</label>
                        <input type="text" name="supplier_name" class="form-control" placeholder="e.g. Kisan Agritech Supplies">
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-agri-primary px-4">Add Spare Part</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
