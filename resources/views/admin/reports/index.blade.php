@extends('layouts.admin')

@section('title', 'Equipment Utilization & Financial Reports — AgriRent Pro')
@section('page_title', 'Fleet Utilization & Financial Analytics')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h5 class="fw-bold mb-1">Equipment Performance & ROI Analysis</h5>
            <p class="text-muted small mb-0">Calculate machine utilization rates, idle days, total rental income and maintenance expenses</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.reports.export_csv', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-outline-success btn-sm">
                <i class="fa-solid fa-file-csv me-1"></i> Export to CSV
            </a>
            <button onclick="window.print()" class="btn btn-outline-secondary btn-sm">
                <i class="fa-solid fa-print me-1"></i> Print Report
            </button>
        </div>
    </div>

    <!-- Date Filter Form -->
    <form action="{{ route('admin.reports.index') }}" method="GET" class="row g-2 mb-4 bg-light p-3 rounded-3">
        <div class="col-md-4">
            <label class="form-label small fw-semibold text-muted">Start Date</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold text-muted">End Date</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-dark btn-sm w-100"><i class="fa-solid fa-magnifying-glass me-1"></i> Generate Analytics</button>
        </div>
    </form>

    <!-- Financial Metrics Summary -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="p-3 rounded-3 bg-light border text-center">
                <div class="small text-muted">Period Rental Revenue</div>
                <div class="h4 fw-bold text-success mb-0">₹{{ number_format($totalRevenue, 2) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 rounded-3 bg-light border text-center">
                <div class="small text-muted">Period Operational Expenses</div>
                <div class="h4 fw-bold text-danger mb-0">₹{{ number_format($totalExpenses, 2) }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 rounded-3 bg-light border text-center">
                <div class="small text-muted">Period Net Gross Profit</div>
                <div class="h4 fw-bold text-primary mb-0">₹{{ number_format($netProfit, 2) }}</div>
            </div>
        </div>
    </div>

    <!-- Machinery Utilization Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light small text-muted text-uppercase">
                <tr>
                    <th>Equipment Code & Machine</th>
                    <th>Status</th>
                    <th>Rented Days</th>
                    <th>Utilization Rate</th>
                    <th>Rental Revenue</th>
                    <th>Maintenance Cost</th>
                    <th>Net ROI</th>
                </tr>
            </thead>
            <tbody>
                @foreach($utilizationData as $u)
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">{{ $u['name'] }}</div>
                            <div class="small text-muted">{{ $u['code'] }} • {{ $u['brand'] }}</div>
                        </td>
                        <td>
                            <span class="badge bg-{{ $u['status'] === 'available' ? 'success' : ($u['status'] === 'on_rent' ? 'primary' : 'secondary') }} text-uppercase" style="font-size: 0.68rem;">
                                {{ str_replace('_', ' ', $u['status']) }}
                            </span>
                        </td>
                        <td>{{ $u['rented_days'] }} days</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="progress flex-grow-1" style="height: 6px;">
                                    <div class="progress-bar bg-{{ $u['utilization_rate'] > 50 ? 'success' : 'warning' }}" role="progressbar" style="width: {{ $u['utilization_rate'] }}%;"></div>
                                </div>
                                <span class="fw-bold small">{{ $u['utilization_rate'] }}%</span>
                            </div>
                        </td>
                        <td class="fw-semibold text-success">₹{{ number_format($u['revenue'], 2) }}</td>
                        <td class="text-danger">₹{{ number_format($u['maintenance_cost'], 2) }}</td>
                        <td class="fw-bold text-dark">₹{{ number_format($u['net_earnings'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
