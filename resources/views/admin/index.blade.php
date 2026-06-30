<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #1A1A2E;
            color: #fff;
            margin: 0;
            padding: 20px;
        }
        .dashboard {
            max-width: 1200px;
            margin: 0 auto;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
            border-bottom: 2px solid rgba(255,215,0,0.2);
            margin-bottom: 30px;
        }
        .header h1 {
            color: #FFD700;
        }
        .btn-logout {
            background: #ff6b6b;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .btn-logout:hover {
            background: #ff5252;
        }
        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: rgba(255,255,255,0.05);
            padding: 20px;
            border-radius: 12px;
            border: 1px solid rgba(255,215,0,0.1);
            text-align: center;
        }
        .stat-card h3 {
            color: #FFD700;
            font-size: 28px;
            margin: 0;
        }
        .stat-card p {
            color: rgba(255,255,255,0.6);
            margin: 5px 0 0;
        }
        .nav {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }
        .nav a {
            background: rgba(255,215,0,0.1);
            color: #FFD700;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .nav a:hover {
            background: rgba(255,215,0,0.2);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="header">
            <h1>Admin Dashboard</h1>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
        
        <div class="stats">
            <div class="stat-card">
                <h3>{{ $totalUsers ?? 0 }}</h3>
                <p>Total Users</p>
            </div>
            <div class="stat-card">
                <h3>{{ $totalProducts ?? 0 }}</h3>
                <p>Total Products</p>
            </div>
            <div class="stat-card">
                <h3>{{ $totalCategories ?? 0 }}</h3>
                <p>Total Categories</p>
            </div>
            <div class="stat-card">
                <h3>{{ $totalOrders ?? 0 }}</h3>
                <p>Total Orders</p>
            </div>
        </div>
        
        <div class="nav">
            <a href="{{ route('admin.products.index') }}">Products</a>
            <a href="{{ route('admin.categories.index') }}">Categories</a>
            <a href="{{ route('admin.users.index') }}">Users</a>
            <a href="{{ route('admin.orders.index') }}">Orders</a>
        </div>
    </div>
</body>
</html>