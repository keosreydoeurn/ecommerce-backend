<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: #1A1A2E;
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .sidebar {
            background: rgba(26, 26, 46, 0.95);
            min-height: 100vh;
            padding: 20px;
            border-right: 1px solid rgba(255,215,0,0.1);
        }

        .sidebar-brand {
            font-size: 24px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid rgba(255,215,0,0.1);
        }

        .sidebar-brand span { color: #FFD700; }

        .sidebar .nav-link {
            color: rgba(255,255,255,0.6);
            padding: 12px 16px;
            border-radius: 8px;
            transition: all 0.3s;
            margin-bottom: 4px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255,215,0,0.1);
            color: #FFD700;
        }

        .sidebar .nav-link i {
            margin-right: 10px;
            width: 20px;
        }

        .sidebar .nav-link.logout {
            color: #ff6b6b;
        }

        .sidebar .nav-link.logout:hover {
            background: rgba(255,107,107,0.1);
        }

        .main-content {
            padding: 20px;
            min-height: 100vh;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 2px solid rgba(255,215,0,0.1);
            margin-bottom: 25px;
        }

        .top-bar h1 {
            color: #FFD700;
            font-size: 24px;
            margin: 0;
        }

        .admin-badge {
            background: rgba(255,215,0,0.15);
            color: #FFD700;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 13px;
        }

        .btn-logout {
            background: #ff6b6b;
            color: #fff;
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: #ff5252;
            transform: translateY(-2px);
        }

        .btn-yellow {
            background: linear-gradient(135deg, #FFD700, #F5A623);
            color: #1A1A2E;
            padding: 8px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-yellow:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(255,215,0,0.3);
            color: #1A1A2E;
        }

        .btn-secondary {
            background: rgba(255,255,255,0.05);
            color: #fff;
            padding: 8px 16px;
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-secondary:hover {
            background: rgba(255,255,255,0.1);
            color: #fff;
        }

        .card {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,215,0,0.1);
            border-radius: 12px;
        }

        .card-body {
            padding: 20px;
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(255,215,0,0.1);
            padding: 15px 20px;
            color: #fff;
        }

        .form-label {
            color: rgba(255,255,255,0.8);
            font-weight: 500;
        }

        .form-control {
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            color: #fff;
            border-radius: 8px;
            padding: 10px 14px;
        }

        .form-control:focus {
            background: rgba(255,255,255,0.08);
            border-color: #FFD700;
            box-shadow: 0 0 0 3px rgba(255,215,0,0.1);
            color: #fff;
        }

        .form-control::placeholder {
            color: rgba(255,255,255,0.3);
        }

        .form-control.is-invalid {
            border-color: #ff6b6b;
        }

        .invalid-feedback {
            color: #ff6b6b;
            font-size: 13px;
        }

        @media (max-width: 768px) {
            .sidebar {
                min-height: auto;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="sidebar-brand">E-<span>Shop</span></div>
                <nav class="nav flex-column">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-pie"></i> Dashboard
                    </a>
                    <a href="{{ route('admin.products.index') }}" class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                        <i class="fas fa-box"></i> Products
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                    <a href="{{ route('admin.orders.index') }}" class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart"></i> Orders
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> Users
                    </a>
                    <hr style="border-color: rgba(255,215,0,0.1);">
                    <form method="POST" action="{{ route('admin.logout') }}" style="margin-top: 10px;">
                        @csrf
                        <button type="submit" class="nav-link logout" style="background: none; border: none; width: 100%; text-align: left;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-9 col-lg-10 main-content">
                <!-- Top Bar -->
                <div class="top-bar">
                    <div>
                        <h1>@yield('title', 'Dashboard')</h1>
                    </div>
                    <div>
                        <span class="admin-badge">{{ Auth::user()->name ?? 'Admin' }}</span>
                    </div>
                </div>

                <!-- Content -->
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>