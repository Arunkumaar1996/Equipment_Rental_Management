@extends('layouts.app')

@section('title', 'AgriRent Pro — Agricultural Equipment Rental & Fleet Management')

@section('content')
<!-- Hero Section -->
<section class="py-4 py-lg-5">
    <div class="container">
        <div class="hero-banner shadow-lg">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <span class="badge bg-warning text-dark fw-bold px-3 py-2 rounded-pill mb-3">
                        <i class="fa-solid fa-bolt me-1"></i> India's #1 Agri Equipment Rental Platform
                    </span>
                    <h1 class="display-5 fw-extrabold mb-3 text-white">
                        Smart Farm Machinery <br><span class="text-warning">On-Demand, Anytime.</span>
                    </h1>
                    <p class="lead mb-4 text-white-50" style="font-size: 1.05rem;">
                        Rent verified 4WD Tractors, Harvesters, Rotavators, Spraying Drones, and JCB Loaders at transparent hourly, daily, and seasonal rates with GPS tracking.
                    </p>

                    <!-- Mobile-First Search Form -->
                    <div class="bg-white p-3 p-md-4 rounded-4 shadow-lg text-dark">
                        <form action="{{ route('equipment.index') }}" method="GET">
                            <div class="row g-2">
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold text-muted mb-1">Looking for Equipment?</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0 text-success"><i class="fa-solid fa-tractor"></i></span>
                                        <input type="text" name="q" class="form-control bg-light border-start-0" placeholder="Tractor, Drone, Harvester...">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold text-muted mb-1">Machinery Category</label>
                                    <select name="category" class="form-select bg-light">
                                        <option value="">All Categories</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-agri-primary w-100 py-2 fs-6">
                                        <i class="fa-solid fa-magnifying-glass me-1"></i> Find Machine
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Quick Chips -->
                    <div class="d-flex flex-wrap gap-2 mt-3 align-items-center">
                        <span class="small text-white-50">Popular:</span>
                        <a href="{{ route('equipment.index', ['q' => 'John Deere']) }}" class="badge bg-white bg-opacity-25 text-white text-decoration-none py-2 px-3 rounded-pill">John Deere 55HP</a>
                        <a href="{{ route('equipment.index', ['q' => 'Harvester']) }}" class="badge bg-white bg-opacity-25 text-white text-decoration-none py-2 px-3 rounded-pill">Track Harvester</a>
                        <a href="{{ route('equipment.index', ['q' => 'Drone']) }}" class="badge bg-white bg-opacity-25 text-white text-decoration-none py-2 px-3 rounded-pill">DJI T40 Drone</a>
                        <a href="{{ route('equipment.index', ['q' => 'Rotavator']) }}" class="badge bg-white bg-opacity-25 text-white text-decoration-none py-2 px-3 rounded-pill">Rotavator 6ft</a>
                    </div>
                </div>

                <div class="col-lg-5 text-center d-none d-lg-block">
                    <img src="https://images.unsplash.com/photo-1592982537447-7440770cbfc9?w=800&auto=format&fit=crop&q=80" alt="Tractor in Field" class="img-fluid rounded-4 shadow-lg border border-3 border-white" style="transform: rotate(2deg); max-height: 380px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Bar -->
<section class="py-2">
    <div class="container">
        <div class="card border-0 shadow-sm rounded-4 p-3 bg-white">
            <div class="row g-3 text-center divide-cols">
                <div class="col-6 col-md-3">
                    <div class="h3 fw-bold text-success mb-0">{{ $stats['total_equipment'] }}+</div>
                    <div class="small text-muted fw-semibold">Machinery Fleet</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="h3 fw-bold text-success mb-0">{{ $stats['total_farmers'] }}+</div>
                    <div class="small text-muted fw-semibold">Active Farmers</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="h3 fw-bold text-warning mb-0">{{ $stats['active_rentals'] }}</div>
                    <div class="small text-muted fw-semibold">Currently on Rent</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="h3 fw-bold text-primary mb-0">{{ $stats['satisfaction_rate'] }}</div>
                    <div class="small text-muted fw-semibold">Customer Rating</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Grid -->
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-success fw-bold small text-uppercase letter-spacing-1">Explore Machinery</span>
                <h2 class="fw-bold mb-0">Browse by Category</h2>
            </div>
            <a href="{{ route('equipment.index') }}" class="btn btn-agri-outline btn-sm">View All <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-3">
            @foreach($categories as $cat)
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="{{ route('equipment.index', ['category' => $cat->slug]) }}" class="card border-0 shadow-sm rounded-4 text-center text-decoration-none p-3 h-100 bg-white transition hover-lift" style="transition: all 0.25s ease;">
                        <div class="rounded-circle bg-light-green text-success mx-auto d-flex align-items-center justify-content-center mb-2" style="width: 58px; height: 58px; background-color: #f0fdf4;">
                            <i class="fa-solid {{ $cat->icon ?? 'fa-tractor' }} fs-4 text-success"></i>
                        </div>
                        <h6 class="fw-bold text-dark mb-1" style="font-size: 0.88rem;">{{ $cat->name }}</h6>
                        <span class="badge bg-light text-muted fw-normal" style="font-size: 0.72rem;">{{ $cat->equipment_count }} Units</span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Featured Machinery Grid -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
            <div>
                <span class="text-warning fw-bold small text-uppercase letter-spacing-1">High Demand Fleet</span>
                <h2 class="fw-bold mb-0">Featured Agricultural Equipment</h2>
            </div>
            <a href="{{ route('equipment.index') }}" class="btn btn-agri-primary btn-sm">Browse All Fleet <i class="fa-solid fa-arrow-right ms-1"></i></a>
        </div>

        <div class="row g-4">
            @foreach($featuredEquipment as $eq)
                <div class="col-md-6 col-lg-4">
                    <div class="equipment-card">
                        <div class="card-img-wrap">
                            <img src="{{ $eq->image_url }}" alt="{{ $eq->name }}">
                            <span class="card-badge status-{{ $eq->status }}">{{ str_replace('_', ' ', $eq->status) }}</span>
                            @if($eq->is_verified)
                                <span class="badge badge-verified position-absolute bottom-0 end-0 m-2">
                                    <i class="fa-solid fa-circle-check text-success me-1"></i> Verified
                                </span>
                            @endif
                        </div>
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="badge bg-light text-muted border text-uppercase" style="font-size: 0.7rem;">{{ $eq->category->name ?? 'Agri Machine' }}</span>
                                <div class="text-warning small fw-bold">
                                    <i class="fa-solid fa-star"></i> {{ number_format($eq->rating_avg, 1) }}
                                </div>
                            </div>
                            <h5 class="fw-bold text-dark mb-1" style="font-size: 1.05rem;">
                                <a href="{{ route('equipment.show', $eq->slug) }}" class="text-dark text-decoration-none">{{ $eq->name }}</a>
                            </h5>
                            <p class="text-muted small mb-2"><i class="fa-solid fa-location-dot text-danger me-1"></i> {{ Str::limit($eq->current_location_name, 35) }}</p>

                            <!-- Specs Chips -->
                            <div class="d-flex gap-2 mb-3">
                                @if($eq->hp_power)
                                    <span class="badge bg-light text-dark border"><i class="fa-solid fa-bolt text-warning me-1"></i> {{ $eq->hp_power }} HP</span>
                                @endif
                                <span class="badge bg-light text-dark border"><i class="fa-solid fa-gas-pump text-primary me-1"></i> {{ $eq->fuel_type }}</span>
                                @if($eq->brand)
                                    <span class="badge bg-light text-dark border">{{ $eq->brand }}</span>
                                @endif
                            </div>

                            <div class="mt-auto pt-3 border-top d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="price-tag">
                                        ₹{{ number_format($eq->pricing->daily_rate ?? 0) }}
                                        <span>/ day</span>
                                    </div>
                                    @if($eq->pricing && $eq->pricing->hourly_rate)
                                        <div class="text-muted" style="font-size: 0.72rem;">₹{{ number_format($eq->pricing->hourly_rate) }} / hr</div>
                                    @endif
                                </div>
                                <a href="{{ route('equipment.show', $eq->slug) }}" class="btn btn-agri-primary btn-sm px-3">
                                    View & Book
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Agriculture Drone Spraying Precision Services Highlight -->
<section class="py-5 bg-light-green border-top border-bottom border-success border-opacity-25" style="background-color: #f0fdf4;">
    <div class="container">
        <div class="row align-items-center g-4 mb-4">
            <div class="col-lg-8">
                <span class="badge bg-success text-white fw-bold px-3 py-2 rounded-pill mb-2">
                    <i class="fa-solid fa-helicopter me-1"></i> Precision Agriculture Drones
                </span>
                <h2 class="fw-extrabold text-dark mb-1">On-Demand Drone Spraying Services</h2>
                <p class="text-secondary lead mb-0" style="font-size: 1.05rem;">
                    Spray 40 Acres in 1 Hour with Centrifugal Atomization Nozzles. Ideal for Nano Urea, Micronutrients, and Bio-Pesticides with DGCA-Certified Pilots.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('equipment.index', ['category' => 'drones-spraying']) }}" class="btn btn-agri-primary px-4 py-2">
                    <i class="fa-solid fa-bolt me-1"></i> Book Drone per Acre
                </a>
            </div>
        </div>

        <div class="row g-4">
            <!-- Drone Feature Card 1 -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-success text-white p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fa-solid fa-droplet fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Per-Acre Transparent Rates</h6>
                            <span class="small text-success fw-bold">From ₹350 - ₹450 / Acre</span>
                        </div>
                    </div>
                    <p class="small text-muted mb-0">Pay only for the exact acres sprayed. Save 90% water and up to 30% chemical costs compared to manual tractor sprayers.</p>
                </div>
            </div>

            <!-- Drone Feature Card 2: Safe Spraying Weather Advisory -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white border-start border-4 border-success">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small fw-bold text-muted text-uppercase"><i class="fa-solid fa-cloud-sun text-warning me-1"></i> Weather Advisory</span>
                        <span class="badge bg-success"><i class="fa-solid fa-circle-check me-1"></i> Ideal for Flight</span>
                    </div>
                    <div class="row text-center g-2 my-2">
                        <div class="col-4">
                            <div class="p-2 bg-light rounded">
                                <div class="text-muted" style="font-size: 0.68rem;">Wind Speed</div>
                                <div class="fw-bold text-dark small">6.4 km/h</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 bg-light rounded">
                                <div class="text-muted" style="font-size: 0.68rem;">Humidity</div>
                                <div class="fw-bold text-dark small">68%</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-2 bg-light rounded">
                                <div class="text-muted" style="font-size: 0.68rem;">Rain Chance</div>
                                <div class="fw-bold text-dark small">5%</div>
                            </div>
                        </div>
                    </div>
                    <p class="small text-success fw-semibold mb-0" style="font-size: 0.75rem;">
                        <i class="fa-solid fa-circle-info me-1"></i> Current wind condition is optimal for low-drift micro droplet spraying.
                    </p>
                </div>
            </div>

            <!-- Drone Feature Card 3: Gov Subsidy Estimator -->
            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-warning text-dark p-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fa-solid fa-landmark fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">SMAM & Drone Didi Scheme</h6>
                            <span class="small text-warning fw-bold">Up to 40-50% Subsidy Support</span>
                        </div>
                    </div>
                    <p class="small text-muted mb-0">Government of India recognized rental subsidy eligible on verified Kisan Drone bookings through AgriRent Pro.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5 bg-light">
    <div class="container text-center">
        <span class="text-success fw-bold small text-uppercase">Seamless 4-Step Process</span>
        <h2 class="fw-bold mb-5">How AgriRent Pro Works</h2>

        <div class="row g-4">
            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-magnifying-glass fs-4"></i>
                    </div>
                    <h5 class="fw-bold">1. Select Machine</h5>
                    <p class="small text-muted mb-0">Browse verified tractors, harvesters, or drones near your farm location.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <div class="rounded-circle bg-warning bg-opacity-10 text-warning mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-calendar-check fs-4"></i>
                    </div>
                    <h5 class="fw-bold">2. Book & Calculate</h5>
                    <p class="small text-muted mb-0">Choose hourly, daily, or seasonal plans with instant transparent pricing.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <div class="rounded-circle bg-primary bg-opacity-10 text-primary mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-truck-fast fs-4"></i>
                    </div>
                    <h5 class="fw-bold">3. Doorstep Delivery</h5>
                    <p class="small text-muted mb-0">Track equipment GPS live to your farm gate with certified operator support.</p>
                </div>
            </div>

            <div class="col-6 col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success mx-auto d-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fa-solid fa-handshake fs-4"></i>
                    </div>
                    <h5 class="fw-bold">4. Work & Return</h5>
                    <p class="small text-muted mb-0">Complete your field work hassle-free with digital handover and easy settlement.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-5">
    <div class="container">
        <div class="card border-0 rounded-4 p-4 p-md-5 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h2 class="fw-bold text-white mb-2">Own Agricultural Equipment?</h2>
                    <p class="text-secondary lead mb-0">List your tractors, rotavators, or drones on AgriRent Pro and earn guaranteed rental income during idle seasons.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('register') }}" class="btn btn-agri-accent btn-lg px-4 py-3">
                        <i class="fa-solid fa-plus-circle me-1"></i> Register as Equipment Owner
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
