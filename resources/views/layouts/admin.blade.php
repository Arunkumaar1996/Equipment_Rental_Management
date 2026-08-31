<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard — AgriRent Pro')</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6.5.1 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Leaflet.js CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        :root {
            --agri-primary: #15803d;
            --agri-primary-dark: #166534;
            --agri-accent: #d97706;
            --agri-dark-sidebar: #0f172a;
            --agri-sidebar-hover: #1e293b;
            --agri-body-bg: #f8fafc;
            --agri-card-border: #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--agri-body-bg);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Admin Layout Structure */
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .admin-sidebar {
            width: 260px;
            background-color: var(--agri-dark-sidebar);
            color: #94a3b8;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            z-index: 1050;
        }

        .admin-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Sidebar Header */
        .sidebar-brand {
            padding: 20px 22px;
            font-size: 1.25rem;
            font-weight: 800;
            color: #ffffff;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .sidebar-brand i {
            color: #f59e0b;
        }

        /* Sidebar Nav Links */
        .sidebar-nav {
            list-style: none;
            padding: 15px 12px;
            margin: 0;
            flex-grow: 1;
            overflow-y: auto;
        }

        .sidebar-heading {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: #64748b;
            padding: 12px 14px 6px;
        }

        .nav-item-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: #cbd5e1;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.88rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }

        .nav-item-link i {
            width: 20px;
            font-size: 1.05rem;
            color: #94a3b8;
        }

        .nav-item-link:hover,
        .nav-item-link.active {
            background-color: var(--agri-primary);
            color: #ffffff;
        }

        .nav-item-link:hover i,
        .nav-item-link.active i {
            color: #ffffff;
        }

        /* Admin Header */
        .admin-header {
            background-color: #ffffff;
            border-bottom: 1px solid var(--agri-card-border);
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        .card {
            border: 1px solid var(--agri-card-border);
            border-radius: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        }

        /* Mobile Sidebar Collapse */
        @media (max-width: 991px) {
            .admin-sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: -260px;
            }
            .admin-sidebar.show {
                left: 0;
            }
            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                background-color: rgba(0,0,0,0.5);
                z-index: 1040;
            }
            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>
    @yield('styles')
</head>
<body>

    <div class="admin-wrapper">
        <!-- Sidebar Backdrop for mobile -->
        <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

        <!-- Sidebar Navigation -->
        <aside class="admin-sidebar" id="adminSidebar">
            <a href="{{ route('home') }}" class="sidebar-brand">
                <i class="fa-solid fa-tractor"></i>
                <span>AgriRent <span style="color: var(--agri-accent);">Pro</span></span>
            </a>

            <ul class="sidebar-nav">
                @if(Auth::user()->isAdmin() || Auth::user()->isStaff())
                    <li class="sidebar-heading">Operations & Dispatch</li>
                    <li>
                        <a href="{{ route('admin.dashboard') }}" class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-gauge-high"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.call_booking.create') }}" class="nav-item-link text-warning fw-bold {{ request()->routeIs('admin.call_booking.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-phone-volume text-warning"></i>
                            <span>Call / Phone Booking</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.bookings.index') }}" class="nav-item-link {{ request()->routeIs('admin.bookings.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-calendar-check"></i>
                            <span>Rental Bookings</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.equipment.index') }}" class="nav-item-link {{ request()->routeIs('admin.equipment.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-tractor"></i>
                            <span>Equipment Fleet</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.tracking.index') }}" class="nav-item-link {{ request()->routeIs('admin.tracking.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-location-crosshairs"></i>
                            <span>Live GPS Telemetry</span>
                        </a>
                    </li>

                    <li class="sidebar-heading">CRM & People</li>
                    <li>
                        <a href="{{ route('admin.users.index') }}" class="nav-item-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-user-gear text-warning"></i>
                            <span>All Users & Staff (CRUD)</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.customers.index') }}" class="nav-item-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-users"></i>
                            <span>Farmers & Customers</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.owners.index') }}" class="nav-item-link {{ request()->routeIs('admin.owners.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-handshake"></i>
                            <span>Partner Owners & Payouts</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.operators.index') }}" class="nav-item-link {{ request()->routeIs('admin.operators.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-id-card-clip"></i>
                            <span>Drone Pilots & Operators</span>
                        </a>
                    </li>

                    <li class="sidebar-heading">Finance & Commerce</li>
                    <li>
                        <a href="{{ route('admin.finances.index') }}" class="nav-item-link {{ request()->routeIs('admin.finances.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-receipt"></i>
                            <span>Invoices & Deposits</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.promotions.index') }}" class="nav-item-link {{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-tags"></i>
                            <span>Coupons & Surge Pricing</span>
                        </a>
                    </li>

                    <li class="sidebar-heading">Fleet Maintenance</li>
                    <li>
                        <a href="{{ route('admin.maintenance.index') }}" class="nav-item-link {{ request()->routeIs('admin.maintenance.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-screwdriver-wrench"></i>
                            <span>Service & Repairs</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.spare_parts.index') }}" class="nav-item-link {{ request()->routeIs('admin.spare_parts.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-boxes-stacked"></i>
                            <span>Spare Parts Stock</span>
                        </a>
                    </li>

                    <li class="sidebar-heading">Marketing & System</li>
                    <li>
                        <a href="{{ route('admin.broadcasts.index') }}" class="nav-item-link {{ request()->routeIs('admin.broadcasts.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-bullhorn text-warning"></i>
                            <span>Agri Broadcasts</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.reports.index') }}" class="nav-item-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-chart-line"></i>
                            <span>Utilization & ROI</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.support.index') }}" class="nav-item-link {{ request()->routeIs('admin.support.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-headset"></i>
                            <span>Support Tickets</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.audit_logs.index') }}" class="nav-item-link {{ request()->routeIs('admin.audit_logs.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>Security Audit Trail</span>
                        </a>
                    </li>
                @elseif(Auth::user()->isOwner())
                    <li class="sidebar-heading">Owner Management</li>
                    <li>
                        <a href="{{ route('owner.dashboard') }}" class="nav-item-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-gauge-high"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('owner.equipment') }}" class="nav-item-link {{ request()->routeIs('owner.equipment*') ? 'active' : '' }}">
                            <i class="fa-solid fa-tractor"></i>
                            <span>My Equipment</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('owner.requests') }}" class="nav-item-link {{ request()->routeIs('owner.requests*') ? 'active' : '' }}">
                            <i class="fa-solid fa-bell"></i>
                            <span>Rental Requests</span>
                        </a>
                    </li>
                @endif
            </ul>

            <div class="p-3 border-top border-secondary border-opacity-25">
                <div class="d-flex align-items-center justify-content-between text-white">
                    <div class="small">
                        <div class="fw-bold">{{ Auth::user()->name }}</div>
                        <div class="badge bg-success text-uppercase">{{ Auth::user()->role }}</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger border-0 text-white"><i class="fa-solid fa-right-from-bracket"></i></button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="admin-content">
            <!-- Header -->
            <header class="admin-header">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-light d-lg-none" type="button" onclick="toggleSidebar()">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                    <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Management Console')</h5>
                </div>

                <div class="d-flex align-items-center gap-3">
                    @if(Auth::user()->isAdmin() || Auth::user()->isStaff())
                        <a href="{{ route('admin.call_booking.create') }}" class="btn btn-sm btn-agri-accent d-none d-sm-inline-flex align-items-center gap-1">
                            <i class="fa-solid fa-phone-volume"></i>
                            <span>New Call Booking</span>
                        </a>
                    @endif
                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                        <i class="fa-solid fa-external-link me-1"></i> Public Site
                    </a>
                </div>
            </header>

            <!-- Alerts -->
            <div class="container-fluid px-4 mt-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                        <i class="fa-solid fa-circle-check me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                        <i class="fa-solid fa-circle-exclamation me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>

            <!-- Page Body -->
            <main class="container-fluid px-4 py-3 flex-grow-1">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Leaflet.js -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        function toggleSidebar() {
            document.getElementById('adminSidebar').classList.toggle('show');
            document.getElementById('sidebarOverlay').classList.toggle('show');
        }
    </script>
    @yield('scripts')
</body>
</html>
