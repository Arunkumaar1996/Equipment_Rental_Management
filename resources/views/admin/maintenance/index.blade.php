@extends('layouts.admin')

@section('title', 'Fleet Maintenance & Repairs — AgriRent Pro')
@section('page_title', 'Machinery Maintenance & Service Logs')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-1">Fleet Service & Preventive Maintenance</h5>
        <p class="text-muted small mb-0">Record oil changes, hydraulic repairs, tyre replacements, and spare part consumption</p>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.spare_parts.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-boxes-stacked me-1"></i> Spare Parts Stock
        </a>
        <button class="btn btn-agri-primary btn-sm" data-bs-toggle="modal" data-bs-target="#maintenanceModal">
            <i class="fa-solid fa-plus me-1"></i> Record Maintenance Log
        </button>
    </div>
</div>

<!-- Fleet Health Alerts Banner -->
@if($alerts['total_alerts_count'] > 0)
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-danger">
                <div class="small text-muted">Maintenance Overdue / Upcoming</div>
                <div class="h5 fw-bold text-danger mb-0">{{ $alerts['maintenance_due']->count() }} Machines</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-warning">
                <div class="small text-muted">Routine Service Due</div>
                <div class="h5 fw-bold text-warning text-dark mb-0">{{ $alerts['service_due']->count() }} Machines</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm p-3 bg-white border-start border-4 border-secondary">
                <div class="small text-muted">Insurance Renewal Due</div>
                <div class="h5 fw-bold text-dark mb-0">{{ $alerts['insurance_expiring']->count() }} Policies</div>
            </div>
        </div>
    </div>
@endif

<!-- Maintenance History Table -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <h5 class="fw-bold mb-3 text-dark">Recent Fleet Maintenance Records</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light small text-muted text-uppercase">
                <tr>
                    <th>Date</th>
                    <th>Equipment</th>
                    <th>Type</th>
                    <th>Meter</th>
                    <th>Technician / Vendor</th>
                    <th>Cost</th>
                    <th>Next Maintenance</th>
                </tr>
            </thead>
            <tbody>
                @forelse($maintenanceRecords as $m)
                    <tr>
                        <td class="small fw-semibold">{{ $m->maintenance_date->format('d M Y') }}</td>
                        <td>
                            <div class="fw-bold text-dark small">{{ $m->equipment->name }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $m->equipment->equipment_code }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border text-uppercase">{{ $m->maintenance_type }}</span>
                        </td>
                        <td>{{ number_format($m->meter_reading, 1) }} hrs</td>
                        <td>{{ $m->technician_name ?? ($m->vendor_name ?? 'In-House') }}</td>
                        <td class="fw-bold text-dark">₹{{ number_format($m->total_cost, 2) }}</td>
                        <td>
                            <div class="small text-muted">{{ $m->next_maintenance_date ? $m->next_maintenance_date->format('d M Y') : 'Auto (90 days)' }}</div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No maintenance records logged yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Record Maintenance -->
<div class="modal fade" id="maintenanceModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold text-success"><i class="fa-solid fa-screwdriver-wrench me-2"></i> Record Maintenance / Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.maintenance.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Equipment</label>
                            <select name="equipment_id" class="form-select" required>
                                <option value="">Select Machine...</option>
                                @foreach($equipmentList as $eq)
                                    <option value="{{ $eq->id }}">{{ $eq->name }} ({{ $eq->equipment_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Maintenance Type</label>
                            <select name="maintenance_type" class="form-select" required>
                                <option value="preventive" selected>Preventive Service</option>
                                <option value="breakdown">Breakdown Repair</option>
                                <option value="emergency">Emergency Field Fix</option>
                                <option value="seasonal">Pre-Season Overhaul</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Date</label>
                            <input type="date" name="maintenance_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Current Meter (hrs)</label>
                            <input type="number" step="0.1" name="meter_reading" class="form-control" placeholder="e.g. 350.5" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Labour Cost (₹)</label>
                            <input type="number" name="labour_cost" class="form-control" value="500">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Technician / Vendor</label>
                            <input type="text" name="technician_name" class="form-control" placeholder="e.g. Vijay Singh">
                        </div>

                        <div class="col-12"><hr class="my-1"></div>
                        <div class="col-12"><h6 class="fw-bold text-dark mb-1">Consume Spare Parts from Inventory (Optional)</h6></div>

                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Select Spare Part</label>
                            <select name="spare_part_id" class="form-select">
                                <option value="">None (No parts consumed)</option>
                                @foreach($spareParts as $sp)
                                    <option value="{{ $sp->id }}">{{ $sp->part_name }} (Stock: {{ $sp->stock_quantity }} {{ $sp->unit }}) — ₹{{ number_format($sp->selling_price) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Quantity</label>
                            <input type="number" name="spare_part_quantity" class="form-control" value="1" min="1">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-semibold">Maintenance Description & Work Performed</label>
                            <textarea name="description" class="form-control" rows="3" placeholder="Oil change, filter replacement, hydraulic seal inspection..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-agri-primary px-4">Save Maintenance Log</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
