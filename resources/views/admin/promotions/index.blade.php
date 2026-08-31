@extends('layouts.admin')

@section('title', 'Promo Coupons & Peak Season Surge Pricing — AgriRent Pro Admin')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h3 class="fw-extrabold text-dark mb-0">🏷️ Promo Coupons & Seasonal Surge Pricing</h3>
        <p class="text-muted small mb-0">Manage seasonal discounts, harvest period surge multiplier rules, and farmer onboarding coupon codes.</p>
    </div>
    <button type="button" class="btn btn-agri-primary btn-sm" data-bs-toggle="modal" data-bs-target="#newCouponModal">
        <i class="fa-solid fa-plus me-1"></i> Create Promo Coupon
    </button>
</div>

<!-- Coupons Roster -->
<div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
    <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-tags text-success me-2"></i> Active Promotional Coupons</h5>
    <div class="row g-3">
        @foreach($coupons as $c)
            <div class="col-md-6 col-lg-3">
                <div class="p-3 border rounded-3 bg-light position-relative h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="badge bg-success font-monospace fs-6">{{ $c['code'] }}</span>
                        <span class="badge bg-warning text-dark">{{ $c['discount_percent'] }}% OFF</span>
                    </div>
                    <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem;">{{ $c['title'] }}</h6>
                    <div class="small text-muted mb-2">{{ $c['category'] }}</div>
                    <div class="mt-auto pt-2 border-top small text-muted d-flex justify-content-between">
                        <span>Used: <strong>{{ $c['usage_count'] }} times</strong></span>
                        <span>Exp: {{ $c['valid_until'] }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

<!-- Seasonal Harvest Surge Multiplier Rules -->
<div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
    <h5 class="fw-bold mb-3 text-dark"><i class="fa-solid fa-chart-line text-warning me-2"></i> Dynamic Peak-Season Surge Rules</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th>Season Trigger</th>
                    <th>Applies To Category</th>
                    <th>Rate Multiplier</th>
                    <th>Active Duration Months</th>
                    <th class="text-end">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($surgeRules as $sr)
                    <tr>
                        <td class="fw-bold text-dark">{{ $sr['season_name'] }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $sr['category'] }}</span></td>
                        <td><span class="badge bg-warning text-dark fw-bold">{{ $sr['multiplier'] }} Peak Rate</span></td>
                        <td class="small text-muted">{{ $sr['months'] }}</td>
                        <td class="text-end">
                            <span class="badge bg-{{ $sr['status'] === 'Active' ? 'success' : 'secondary' }}">
                                {{ $sr['status'] }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Modal: Create Coupon -->
<div class="modal fade" id="newCouponModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content rounded-4 border-0 shadow">
            <form action="{{ route('admin.promotions.coupons.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white py-3 border-0">
                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-plus-circle me-2"></i> Create Promo Coupon</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Coupon Code (Uppercase)</label>
                        <input type="text" name="code" class="form-control font-monospace" placeholder="e.g. DIWALI20" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Campaign Title</label>
                        <input type="text" name="title" class="form-control" placeholder="e.g. Festive Sowing Discount" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Discount Percentage (%)</label>
                        <input type="number" name="discount_percent" class="form-control" min="1" max="100" value="15" required>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-agri-primary">Save & Activate Coupon</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
