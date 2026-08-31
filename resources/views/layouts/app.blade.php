<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AgriRent Pro — Agricultural Equipment Rental & Management')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Leaflet.js CSS for GPS Maps -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --agri-primary: #15803d; /* Forest Green */
            --agri-primary-dark: #166534;
            --agri-primary-light: #22c55e;
            --agri-accent: #d97706; /* Harvest Gold / Amber */
            --agri-accent-hover: #b45309;
            --agri-dark: #0f172a; /* Slate 900 */
            --agri-surface: #ffffff;
            --agri-bg: #f8fafc;
            --agri-light-green: #f0fdf4;
            --agri-border: #e2e8f0;
            --agri-text-muted: #64748b;
            --agri-radius: 12px;
            --agri-radius-lg: 18px;
            --agri-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
            --agri-shadow-hover: 0 10px 25px -5px rgba(21, 128, 61, 0.18);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--agri-bg);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-bottom: 70px; /* Space for mobile bottom nav */
        }

        @media (min-width: 992px) {
            body {
                padding-bottom: 0;
            }
        }

        /* Top Navbar */
        .agri-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--agri-border);
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            padding: 12px 0;
        }

        .brand-logo {
            font-weight: 800;
            font-size: 1.35rem;
            color: var(--agri-primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-logo i {
            color: var(--agri-accent);
            font-size: 1.5rem;
        }

        /* Buttons */
        .btn-agri-primary {
            background: linear-gradient(135deg, var(--agri-primary) 0%, var(--agri-primary-dark) 100%);
            color: #ffffff;
            font-weight: 600;
            border: none;
            border-radius: var(--agri-radius);
            padding: 10px 20px;
            transition: all 0.25s ease;
        }

        .btn-agri-primary:hover {
            background: linear-gradient(135deg, var(--agri-primary-dark) 0%, #14532d 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: var(--agri-shadow-hover);
        }

        .btn-agri-accent {
            background: linear-gradient(135deg, var(--agri-accent) 0%, var(--agri-accent-hover) 100%);
            color: #ffffff;
            font-weight: 600;
            border: none;
            border-radius: var(--agri-radius);
            padding: 10px 20px;
            transition: all 0.25s ease;
        }

        .btn-agri-accent:hover {
            color: #ffffff;
            background: linear-gradient(135deg, var(--agri-accent-hover) 0%, #92400e 100%);
            transform: translateY(-1px);
        }

        .btn-agri-outline {
            border: 2px solid var(--agri-primary);
            color: var(--agri-primary);
            font-weight: 600;
            border-radius: var(--agri-radius);
            padding: 8px 18px;
            background: transparent;
            transition: all 0.2s ease;
        }

        .btn-agri-outline:hover {
            background-color: var(--agri-primary);
            color: #ffffff;
        }

        /* Equipment Cards */
        .equipment-card {
            background: #ffffff;
            border-radius: var(--agri-radius-lg);
            border: 1px solid var(--agri-border);
            overflow: hidden;
            box-shadow: var(--agri-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .equipment-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--agri-shadow-hover);
            border-color: #86efac;
        }

        .equipment-card .card-img-wrap {
            position: relative;
            height: 210px;
            overflow: hidden;
            background-color: #e2e8f0;
        }

        .equipment-card .card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .equipment-card:hover .card-img-wrap img {
            transform: scale(1.05);
        }

        .card-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 4px 10px;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-available { background-color: #dcfce7; color: #166534; }
        .status-on-rent { background-color: #dbeafe; color: #1e40af; }
        .status-maintenance { background-color: #fee2e2; color: #991b1b; }

        .price-tag {
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--agri-primary);
        }

        .price-tag span {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--agri-text-muted);
        }

        /* Mobile Bottom Nav */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: #ffffff;
            border-top: 1px solid var(--agri-border);
            display: flex;
            justify-content: space-around;
            padding: 8px 0 6px;
            z-index: 1040;
            box-shadow: 0 -3px 12px rgba(0,0,0,0.06);
        }

        .mobile-nav-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            color: #64748b;
            text-decoration: none;
            font-size: 0.72rem;
            font-weight: 600;
            transition: color 0.2s ease;
        }

        .mobile-nav-item i {
            font-size: 1.2rem;
            margin-bottom: 2px;
        }

        .mobile-nav-item.active,
        .mobile-nav-item:hover {
            color: var(--agri-primary);
        }

        /* Footer */
        .agri-footer {
            background-color: var(--agri-dark);
            color: #94a3b8;
            padding: 50px 0 25px;
            margin-top: auto;
        }

        .agri-footer h5 {
            color: #ffffff;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .agri-footer a {
            color: #cbd5e1;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .agri-footer a:hover {
            color: #4ade80;
        }

        /* Hero section */
        .hero-banner {
            background: linear-gradient(135deg, #064e3b 0%, #15803d 60%, #166534 100%);
            color: #ffffff;
            border-radius: var(--agri-radius-lg);
            padding: 45px 25px;
            position: relative;
            overflow: hidden;
        }

        .badge-verified {
            background-color: #bbf7d0;
            color: #14532d;
            font-size: 0.75rem;
            font-weight: 700;
            border-radius: 6px;
            padding: 3px 8px;
        }
    </style>
    @yield('styles')
</head>
<body>

    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-expand-lg agri-navbar sticky-top">
        <div class="container">
            <a class="brand-logo" href="{{ route('home') }}">
                <i class="fa-solid fa-tractor"></i>
                <span>AgriRent <span style="color: var(--agri-accent);">Pro</span></span>
            </a>

            <!-- Search bar on desktop -->
            <form class="d-none d-lg-flex mx-auto" action="{{ route('equipment.index') }}" method="GET" style="max-width: 380px; width: 100%;">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="q" class="form-control bg-light border-start-0 ps-0" placeholder="Search Tractors, Harvesters, Drones..." value="{{ request('q') }}">
                    <button class="btn btn-agri-primary" type="submit">Search</button>
                </div>
            </form>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2 my-3 my-lg-0">
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('home') ? 'text-success fw-bold' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-semibold {{ request()->routeIs('equipment.*') ? 'text-success fw-bold' : '' }}" href="{{ route('equipment.index') }}">Browse Machinery</a>
                    </li>

                    @guest
                        <li class="nav-item ms-lg-2">
                            <a class="btn btn-agri-outline w-100" href="{{ route('login') }}"><i class="fa-solid fa-arrow-right-to-bracket me-1"></i> Login</a>
                        </li>
                        <li class="nav-item mt-2 mt-lg-0">
                            <a class="btn btn-agri-primary w-100" href="{{ route('register') }}"><i class="fa-solid fa-user-plus me-1"></i> Register</a>
                        </li>
                    @else
                        <li class="nav-item dropdown ms-lg-2">
                            <a class="nav-link dropdown-toggle fw-bold text-dark d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                                <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                                    <i class="fa-solid fa-user"></i>
                                </div>
                                <span>{{ Auth::user()->name }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3">
                                @if(Auth::user()->isAdmin() || Auth::user()->isStaff())
                                    <li><a class="dropdown-item py-2 fw-semibold" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high text-primary me-2"></i> Admin Panel</a></li>
                                @elseif(Auth::user()->isOwner())
                                    <li><a class="dropdown-item py-2 fw-semibold" href="{{ route('owner.dashboard') }}"><i class="fa-solid fa-warehouse text-warning me-2"></i> Owner Dashboard</a></li>
                                @else
                                    <li><a class="dropdown-item py-2 fw-semibold" href="{{ route('customer.dashboard') }}"><i class="fa-solid fa-grid-2 text-success me-2"></i> My Dashboard</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.bookings') }}"><i class="fa-solid fa-calendar-check text-muted me-2"></i> My Bookings</a></li>
                                    <li><a class="dropdown-item py-2" href="{{ route('customer.invoices') }}"><i class="fa-solid fa-file-invoice text-muted me-2"></i> Invoices</a></li>
                                @endif
                                <li><a class="dropdown-item py-2" href="{{ route('profile') }}"><i class="fa-solid fa-gear text-muted me-2"></i> Settings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger py-2"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Global Toast / Alerts -->
    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center rounded-3 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-check fs-5 me-2"></i>
                <div>{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center rounded-3 shadow-sm" role="alert">
                <i class="fa-solid fa-circle-exclamation fs-5 me-2"></i>
                <div>{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Mobile Bottom Navigation Bar (Visible on mobile screens) -->
    <nav class="mobile-bottom-nav d-lg-none">
        <a href="{{ route('home') }}" class="mobile-nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
            <i class="fa-solid fa-house"></i>
            <span>Home</span>
        </a>
        <a href="{{ route('equipment.index') }}" class="mobile-nav-item {{ request()->routeIs('equipment.*') ? 'active' : '' }}">
            <i class="fa-solid fa-tractor"></i>
            <span>Rent</span>
        </a>
        @auth
            @if(Auth::user()->isCustomer())
                <a href="{{ route('customer.bookings') }}" class="mobile-nav-item {{ request()->routeIs('customer.bookings*') ? 'active' : '' }}">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Bookings</span>
                </a>
                <a href="{{ route('customer.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-user"></i>
                    <span>Account</span>
                </a>
            @elseif(Auth::user()->isOwner())
                <a href="{{ route('owner.requests') }}" class="mobile-nav-item {{ request()->routeIs('owner.requests*') ? 'active' : '' }}">
                    <i class="fa-solid fa-bell"></i>
                    <span>Requests</span>
                </a>
                <a href="{{ route('owner.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-warehouse"></i>
                    <span>Fleet</span>
                </a>
            @else
                <a href="{{ route('admin.dashboard') }}" class="mobile-nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Admin</span>
                </a>
            @endif
        @else
            <a href="{{ route('login') }}" class="mobile-nav-item {{ request()->routeIs('login') ? 'active' : '' }}">
                <i class="fa-solid fa-arrow-right-to-bracket"></i>
                <span>Login</span>
            </a>
        @endauth
        <a href="tel:+917418191487" class="mobile-nav-item text-success">
            <i class="fa-solid fa-phone-volume"></i>
            <span>Call Us</span>
        </a>
    </nav>

    <!-- Footer -->
    <footer class="agri-footer">
        <div class="container">
            <!-- Test Site Notice Banner -->
            <div class="p-3 mb-4 rounded-3 text-dark d-flex align-items-center gap-3" style="background-color: #fef3c7; border-left: 5px solid #d97706;">
                <div class="rounded-circle bg-warning text-dark p-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; min-width: 38px;">
                    <i class="fa-solid fa-triangle-exclamation fs-5"></i>
                </div>
                <div class="small">
                    <strong class="text-dark">Test & Demonstration Portal Notice:</strong>
                    <span class="text-secondary"> This website is built for system testing, evaluation, and demonstration purposes. Machinery bookings, pricing calculations, and telemetry are simulated.</span>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="brand-logo text-white mb-3">
                        <i class="fa-solid fa-tractor text-warning"></i>
                        <span>AgriRent <span style="color: #fbbf24;">Pro</span></span>
                    </div>
                    <p class="small text-secondary">Empowering Indian farmers and agricultural contractors with verified, high-performance machinery, precision drone spraying, GPS tracking, and flexible rental plans.</p>
                    <div class="d-flex gap-3 mt-3">
                        <a href="https://wa.me/917418191487" target="_blank" class="btn btn-sm btn-outline-secondary rounded-circle"><i class="fa-brands fa-whatsapp text-success"></i></a>
                        <a href="mailto:aruntech1996@gmail.com" class="btn btn-sm btn-outline-secondary rounded-circle"><i class="fa-solid fa-envelope text-warning"></i></a>
                        <a href="tel:+917418191487" class="btn btn-sm btn-outline-secondary rounded-circle"><i class="fa-solid fa-phone text-info"></i></a>
                    </div>
                </div>
                <div class="col-6 col-lg-2">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><a href="{{ route('equipment.index') }}">Browse Catalog</a></li>
                        <li><a href="{{ route('login') }}">Customer Portal</a></li>
                        <li><a href="{{ route('register') }}">List Your Equipment</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h5>Machinery Categories</h5>
                    <ul class="list-unstyled small d-flex flex-column gap-2">
                        <li><a href="{{ route('equipment.index', ['category' => 'tractors-power-tillers']) }}">Tractors & Tillers</a></li>
                        <li><a href="{{ route('equipment.index', ['category' => 'harvesting-threshing']) }}">Combine Harvesters</a></li>
                        <li><a href="{{ route('equipment.index', ['category' => 'drones-spraying']) }}">Agri Spraying Drones</a></li>
                        <li><a href="{{ route('equipment.index', ['category' => 'land-prep-tillage']) }}">Rotavators & Ploughs</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5>Contact & Headquarters</h5>
                    <p class="small text-secondary mb-2">
                        <i class="fa-solid fa-phone text-warning me-2"></i>
                        <a href="tel:+917418191487" class="text-secondary text-decoration-none">+91 74181 91487</a>
                    </p>
                    <p class="small text-secondary mb-2">
                        <i class="fa-solid fa-envelope text-warning me-2"></i>
                        <a href="mailto:aruntech1996@gmail.com" class="text-secondary text-decoration-none">aruntech1996@gmail.com</a>
                    </p>
                    <p class="small text-secondary mb-0">
                        <i class="fa-solid fa-location-dot text-warning me-2"></i>
                        Alwarthirunagar, Valasaravakkam, Chennai - 600 087.
                    </p>
                </div>
            </div>
            <hr class="border-secondary my-4">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center small text-secondary">
                <div>&copy; {{ date('Y') }} AgriRent Pro. Agricultural Equipment Rental Platform. All rights reserved.</div>
                <div class="mt-2 mt-md-0 d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark fw-bold">Test Demonstration Site</span>
                    <span class="badge bg-dark border border-secondary text-light">Laravel 12 & MySQL</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery 3.7.1 -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Leaflet.js for Maps -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    @yield('scripts')
</body>
</html>
