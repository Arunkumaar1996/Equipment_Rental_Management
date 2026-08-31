@extends('layouts.app')

@section('title', 'Browse Agricultural Equipment — AgriRent Pro')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h3 class="fw-bold mb-1">Browse Agricultural Machinery</h3>
            <p class="text-muted small mb-0">Verified tractors, tillers, harvesters & drones ready for deployment</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <!-- Mobile Filter Trigger -->
            <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas">
                <i class="fa-solid fa-filter me-1"></i> Filters
            </button>
            <!-- Sort Selector -->
            <select id="sortSelector" class="form-select form-select-sm bg-white" style="width: 170px;">
                <option value="featured" {{ request('sort') === 'featured' ? 'selected' : '' }}>Featured First</option>
                <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                <option value="hp_high" {{ request('sort') === 'hp_high' ? 'selected' : '' }}>Highest Horsepower</option>
                <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Newest Listed</option>
            </select>
        </div>
    </div>

    <div class="row g-4">
        <!-- Desktop Filters Sidebar -->
        <div class="col-lg-3 d-none d-lg-block">
            <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top bg-white" style="top: 85px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0 text-success"><i class="fa-solid fa-sliders me-2"></i> Filters</h5>
                    <a href="{{ route('equipment.index') }}" class="small text-muted text-decoration-none">Reset</a>
                </div>

                <form id="filterFormDesktop">
                    <!-- Search -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Keyword</label>
                        <input type="text" name="q" class="form-control form-control-sm bg-light" placeholder="Brand, Model, City..." value="{{ request('q') }}">
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Category</label>
                        <select name="category" class="form-select form-select-sm bg-light">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Brand -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Brand</label>
                        <select name="brand" class="form-select form-select-sm bg-light">
                            <option value="">All Brands</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand }}" {{ request('brand') === $brand ? 'selected' : '' }}>{{ $brand }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Min HP -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Minimum HP</label>
                        <input type="number" name="min_hp" class="form-control form-control-sm bg-light" placeholder="e.g. 40" value="{{ request('min_hp') }}">
                    </div>

                    <!-- Fuel Type -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-muted">Fuel Type</label>
                        <select name="fuel_type" class="form-select form-select-sm bg-light">
                            <option value="">Any Fuel</option>
                            <option value="Diesel" {{ request('fuel_type') === 'Diesel' ? 'selected' : '' }}>Diesel</option>
                            <option value="Petrol" {{ request('fuel_type') === 'Petrol' ? 'selected' : '' }}>Petrol</option>
                            <option value="Electric" {{ request('fuel_type') === 'Electric' ? 'selected' : '' }}>Electric / Battery</option>
                            <option value="None" {{ request('fuel_type') === 'None' ? 'selected' : '' }}>Implement / Non-motorized</option>
                        </select>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="button" onclick="applyFilters()" class="btn btn-agri-primary btn-sm">
                            <i class="fa-solid fa-check me-1"></i> Apply Filters
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Equipment Results Grid -->
        <div class="col-lg-9">
            <div id="equipmentContainer">
                @include('equipment.partials.cards_grid', ['equipmentList' => $equipmentList])
            </div>

            <!-- Pagination -->
            <div id="paginationContainer" class="d-flex justify-content-center mt-5">
                {{ $equipmentList->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<!-- Mobile Offcanvas Filter Drawer -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="filterOffcanvas">
    <div class="offcanvas-header border-bottom">
        <h5 class="offcanvas-title fw-bold text-success"><i class="fa-solid fa-sliders me-2"></i> Filter Equipment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <form id="filterFormMobile">
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Search</label>
                <input type="text" name="q" class="form-control bg-light" placeholder="Search..." value="{{ request('q') }}">
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Category</label>
                <select name="category" class="form-select bg-light">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-bold text-muted">Brand</label>
                <select name="brand" class="form-select bg-light">
                    <option value="">All Brands</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand }}" {{ request('brand') === $brand ? 'selected' : '' }}>{{ $brand }}</option>
                    @endforeach
                </select>
            </div>
            <div class="d-grid mt-4">
                <button type="button" onclick="applyMobileFilters()" class="btn btn-agri-primary py-2" data-bs-dismiss="offcanvas">
                    Apply Filters
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function applyFilters() {
        const formData = new FormData(document.getElementById('filterFormDesktop'));
        const params = new URLSearchParams(formData);
        params.set('sort', document.getElementById('sortSelector').value);

        fetchEquipment(params.toString());
    }

    function applyMobileFilters() {
        const formData = new FormData(document.getElementById('filterFormMobile'));
        const params = new URLSearchParams(formData);
        params.set('sort', document.getElementById('sortSelector').value);

        fetchEquipment(params.toString());
    }

    document.getElementById('sortSelector').addEventListener('change', function() {
        applyFilters();
    });

    function fetchEquipment(queryString) {
        window.history.pushState({}, '', '{{ route('equipment.index') }}?' + queryString);

        $.ajax({
            url: '{{ route('equipment.index') }}?' + queryString,
            type: 'GET',
            dataType: 'json',
            beforeSend: function() {
                $('#equipmentContainer').css('opacity', '0.5');
            },
            success: function(response) {
                $('#equipmentContainer').css('opacity', '1').html(response.html);
                $('#paginationContainer').html(response.pagination);
            },
            error: function() {
                $('#equipmentContainer').css('opacity', '1');
            }
        });
    }
</script>
@endsection
