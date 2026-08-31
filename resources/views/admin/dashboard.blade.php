@extends('layouts.admin')

@section('title', 'Executive Operations Dashboard — AgriRent Pro Admin')
@section('page_title', 'Platform Executive Operations Dashboard')

@section('content')
<!-- Quick Action Command Bar -->
<div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="badge bg-success text-white p-2 rounded-circle"><i class="fa-solid fa-bolt"></i></span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Quick Operations Hub</h6>
                <div class="small text-muted">Execute fast dispatches, broadcasts, and settlements</div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.call_booking.create') }}" class="btn btn-sm btn-agri-accent">
                <i class="fa-solid fa-phone-volume me-1"></i> New Phone Booking
            </a>
            <a href="{{ route('admin.equipment.create') }}" class="btn btn-sm btn-agri-primary">
                <i class="fa-solid fa-plus-circle me-1"></i> Add Machine
            </a>
            <a href="{{ route('admin.broadcasts.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-bullhorn text-warning me-1"></i> Send Broadcast
            </a>
            <a href="{{ route('admin.finances.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-file-invoice-dollar me-1"></i> Invoices & Ledger
            </a>
        </div>
    </div>
</div>

<!-- Critical Maintenance & Safe Spraying Weather Banner -->
<div class="row g-3 mb-4">
    @if($alerts['total_alerts_count'] > 0 || $lowStockParts->isNotEmpty())
        <div class="col-lg-7">
            <div class="alert alert-warning border-0 rounded-4 shadow-sm p-3 h-100 d-flex align-items-start gap-3 mb-0">
                <div class="rounded-circle bg-warning text-dark p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
                    <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                </div>
                <div class="flex-grow-1">
                    <h6 class="fw-bold text-dark mb-1">Fleet Maintenance & Compliance Attention Required</h6>
                    <div class="small text-dark text-opacity-75">
                        @if($alerts['maintenance_due']->isNotEmpty())
                            <span class="badge bg-danger me-1">{{ $alerts['maintenance_due']->count() }} Maintenance Due</span>
                        @endif
                        @if($alerts['service_due']->isNotEmpty())
                            <span class="badge bg-warning text-dark me-1">{{ $alerts['service_due']->count() }} Routine Service Due</span>
                        @endif
                        @if($alerts['insurance_expiring']->isNotEmpty())
                            <span class="badge bg-secondary me-1">{{ $alerts['insurance_expiring']->count() }} Insurance Expiring</span>
                        @endif
                        @if($lowStockParts->isNotEmpty())
                            <span class="badge bg-dark me-1">{{ $lowStockParts->count() }} Spare Parts Low Stock</span>
                        @endif
                    </div>
                </div>
                <a href="{{ route('admin.maintenance.index') }}" class="btn btn-sm btn-dark align-self-center">Review Alerts</a>
            </div>
        </div>
    @endif

    <!-- Live Weather Advisory Widget -->
    <div class="col-lg-{{ ($alerts['total_alerts_count'] > 0 || $lowStockParts->isNotEmpty()) ? '5' : '12' }}">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white border-start border-4 border-success h-100">
            <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small fw-bold text-muted"><i class="fa-solid fa-cloud-sun text-warning me-1"></i> Live Field Weather & Drone Flight Advisory</span>
                <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i> Safe for Flight</span>
            </div>
            <div class="row text-center g-2 my-1">
                <div class="col-3">
                    <div class="p-1 bg-light rounded">
                        <div class="text-muted" style="font-size: 0.65rem;">Wind Speed</div>
                        <div class="fw-bold text-dark small">6.4 km/h</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-1 bg-light rounded">
                        <div class="text-muted" style="font-size: 0.65rem;">Humidity</div>
                        <div class="fw-bold text-dark small">68%</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-1 bg-light rounded">
                        <div class="text-muted" style="font-size: 0.65rem;">Temp</div>
                        <div class="fw-bold text-dark small">27 °C</div>
                    </div>
                </div>
                <div class="col-3">
                    <div class="p-1 bg-light rounded">
                        <div class="text-muted" style="font-size: 0.65rem;">Visibility</div>
                        <div class="fw-bold text-success small">10 KM</div>
                    </div>
                </div>
            </div>
            <div class="text-muted" style="font-size: 0.72rem;">
                <i class="fa-solid fa-circle-info text-success me-1"></i> Optimal micro-droplet spraying conditions across Mandya & Ramanagara field sectors.
            </div>
        </div>
    </div>
</div>

<!-- Primary Executive KPI Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-success bg-opacity-10 text-success p-3">
                    <i class="fa-solid fa-tractor fs-4"></i>
                </div>
                <div>
                    <div class="h4 fw-bold mb-0 text-success">{{ $totalEquipment }}</div>
                    <div class="small text-muted">Fleet Machinery</div>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top d-flex justify-content-between small text-muted">
                <span>{{ $availableEquipment }} Available</span>
                <span class="text-primary fw-semibold">{{ $onRentEquipment }} Active on Rent</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-3">
                    <i class="fa-solid fa-indian-rupee-sign fs-4"></i>
                </div>
                <div>
                    <div class="h4 fw-bold mb-0 text-primary">₹{{ number_format($totalRevenue) }}</div>
                    <div class="small text-muted">Collected Revenue</div>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top d-flex justify-content-between small text-muted">
                <span>Receivables:</span>
                <span class="text-danger fw-semibold">₹{{ number_format($outstandingAmount) }}</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-warning bg-opacity-10 text-warning p-3">
                    <i class="fa-solid fa-clock-rotate-left fs-4"></i>
                </div>
                <div>
                    <div class="h4 fw-bold mb-0 text-warning">{{ $pendingBookingsCount }}</div>
                    <div class="small text-muted">Pending Approvals</div>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top d-flex justify-content-between small text-muted">
                <span>Active Rentals:</span>
                <span class="fw-bold text-dark">{{ $activeRentalsCount }}</span>
            </div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-white">
            <div class="d-flex align-items-center gap-3">
                <div class="rounded-3 bg-info bg-opacity-10 text-info p-3">
                    <i class="fa-solid fa-users fs-4"></i>
                </div>
                <div>
                    <div class="h4 fw-bold mb-0 text-dark">{{ $totalCustomers + $totalOwners }}</div>
                    <div class="small text-muted">Registered Users</div>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top d-flex justify-content-between small text-muted">
                <span><a href="{{ route('admin.customers.index') }}" class="text-decoration-none text-muted">{{ $totalCustomers }} Farmers</a></span>
                <span><a href="{{ route('admin.owners.index') }}" class="text-decoration-none text-muted">{{ $totalOwners }} Partners</a></span>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="row g-4 mb-4">
    <!-- Revenue Trend -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold text-dark mb-0"><i class="fa-solid fa-chart-area text-success me-2"></i> Rental Revenue Trend (Last 6 Months)</h5>
                <span class="badge bg-light text-muted border">INR (₹)</span>
            </div>
            <div style="height: 280px;">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Fleet Status Distribution -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
            <h5 class="fw-bold text-dark mb-3"><i class="fa-solid fa-chart-pie text-warning me-2"></i> Fleet Utilization Status</h5>
            <div style="height: 240px;" class="d-flex align-items-center justify-content-center">
                <canvas id="fleetStatusChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Bookings Table -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0 text-dark">Recent Equipment Bookings</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.call_booking.create') }}" class="btn btn-sm btn-agri-accent">
                <i class="fa-solid fa-phone me-1"></i> Phone Order
            </a>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light small text-muted text-uppercase">
                <tr>
                    <th>Booking #</th>
                    <th>Customer</th>
                    <th>Equipment</th>
                    <th>Rental Dates</th>
                    <th>Total</th>
                    <th>Source</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentBookings as $b)
                    <tr>
                        <td class="fw-bold text-dark">{{ $b->booking_number }}</td>
                        <td>
                            <div class="fw-bold text-dark small">{{ $b->customer->name }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $b->customer->phone }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark small">{{ $b->equipment->name }}</div>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $b->equipment->equipment_code }}</div>
                        </td>
                        <td>
                            <div class="small fw-semibold">{{ $b->rental_start_date->format('d M') }} – {{ $b->rental_end_date->format('d M Y') }}</div>
                        </td>
                        <td class="fw-bold text-success">₹{{ number_format($b->total_amount, 2) }}</td>
                        <td>
                            <span class="badge bg-light text-dark border text-uppercase" style="font-size: 0.68rem;">
                                <i class="fa-solid fa-{{ $b->booking_source === 'phone_call' ? 'phone text-warning' : 'globe text-primary' }} me-1"></i>
                                {{ str_replace('_', ' ', $b->booking_source) }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ in_array($b->booking_status, ['confirmed', 'on_rent', 'completed']) ? 'success' : ($b->booking_status === 'rejected' ? 'danger' : 'warning text-dark') }} text-uppercase" style="font-size: 0.68rem;">
                                {{ $b->booking_status }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.bookings.show', $b->id) }}" class="btn btn-sm btn-outline-secondary" style="font-size: 0.75rem;">
                                Manage
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">No bookings recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Revenue Line Chart
        const ctxRev = document.getElementById('revenueChart').getContext('2d');
        new Chart(ctxRev, {
            type: 'line',
            data: {
                labels: @json($revenueMonths),
                datasets: [{
                    label: 'Revenue (INR)',
                    data: @json($revenueValues),
                    borderColor: '#15803d',
                    backgroundColor: 'rgba(21, 128, 61, 0.1)',
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#15803d',
                    pointRadius: 5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                    x: { grid: { display: false } }
                }
            }
        });

        // Fleet Distribution Doughnut
        const ctxFleet = document.getElementById('fleetStatusChart').getContext('2d');
        new Chart(ctxFleet, {
            type: 'doughnut',
            data: {
                labels: ['Available', 'On Rent', 'Under Maintenance', 'Reserved'],
                datasets: [{
                    data: [
                        {{ $statusDistribution['available'] }},
                        {{ $statusDistribution['on_rent'] }},
                        {{ $statusDistribution['maintenance'] }},
                        {{ $statusDistribution['reserved'] }}
                    ],
                    backgroundColor: ['#22c55e', '#3b82f6', '#ef4444', '#f59e0b'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                }
            }
        });
    });
</script>
@endsection
