<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Yellow · Admin Dashboard</title>
  <!-- Chart.js, Font Awesome, Inter font -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <!-- jQuery for AJAX -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Inter', sans-serif;
      background: #0b0b12;
      color: #eef2f6;
      min-height: 100vh;
    }

    .admin-wrapper {
      display: flex;
      min-height: 100vh;
    }

    /* ----- SIDEBAR · yellow accent ----- */
    .sidebar {
      width: 260px;
      background: #0a0a14;
      padding: 30px 20px;
      border-right: 1px solid rgba(255, 215, 0, 0.08);
      flex-shrink: 0;
      box-shadow: 2px 0 24px rgba(0,0,0,0.5);
      backdrop-filter: blur(4px);
    }

    .sidebar-logo {
      font-size: 26px;
      font-weight: 800;
      letter-spacing: -0.5px;
      color: #f0f4fa;
      margin-bottom: 36px;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .sidebar-logo span {
      color: #f5c842;
      text-shadow: 0 0 12px rgba(245, 200, 66, 0.2);
    }

    .sidebar-menu {
      list-style: none;
    }

    .sidebar-menu li {
      margin-bottom: 6px;
    }

    .sidebar-menu a {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 12px 16px;
      color: rgba(255,255,255,0.45);
      text-decoration: none;
      border-radius: 12px;
      transition: all 0.2s ease;
      font-weight: 500;
      font-size: 15px;
      cursor: pointer;
    }

    .sidebar-menu a i {
      width: 22px;
      font-size: 1.1rem;
      text-align: center;
    }

    .sidebar-menu a:hover,
    .sidebar-menu a.active {
      background: rgba(245, 200, 66, 0.08);
      color: #f5c842;
      box-shadow: inset 0 0 0 1px rgba(245, 200, 66, 0.12);
    }

    .sidebar-menu .logout {
      margin-top: 40px;
      border-top: 1px solid rgba(255,255,255,0.04);
      padding-top: 22px;
    }

    .sidebar-menu .logout a {
      color: #f87171;
    }

    .sidebar-menu .logout a:hover {
      background: rgba(248, 113, 113, 0.06);
      color: #f87171;
    }

    /* ----- MAIN CONTENT ----- */
    .main-content {
      flex: 1;
      padding: 32px 36px;
      overflow-y: auto;
      background: #12121f;
    }

    /* ----- HEADER · yellow glow ----- */
    .page-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 34px;
      padding: 18px 28px;
      background: rgba(255, 215, 0, 0.02);
      border-radius: 18px;
      border: 1px solid rgba(255, 215, 0, 0.05);
      backdrop-filter: blur(8px);
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }

    .page-header h1 {
      color: #f0f4fa;
      font-size: 28px;
      font-weight: 700;
      letter-spacing: -0.3px;
    }

    .page-header h1 span {
      color: #f5c842;
      text-shadow: 0 0 20px rgba(245, 200, 66, 0.15);
    }

    .page-header .admin-info {
      display: flex;
      align-items: center;
      gap: 14px;
      color: rgba(255,255,255,0.5);
      font-weight: 400;
    }

    .avatar {
      width: 42px;
      height: 42px;
      border-radius: 40px;
      background: linear-gradient(145deg, #f5c842, #d4a82c);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 700;
      font-size: 1.2rem;
      color: #0b0b12;
      box-shadow: 0 0 0 2px rgba(245, 200, 66, 0.2);
    }

    /* ----- STATS · yellow cards ----- */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
      gap: 22px;
      margin-bottom: 34px;
    }

    .stat-card {
      background: rgba(255,255,255,0.02);
      padding: 24px 16px;
      border-radius: 18px;
      border: 1px solid rgba(255, 215, 0, 0.04);
      text-align: center;
      transition: all 0.25s ease;
      backdrop-filter: blur(6px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.2);
    }

    .stat-card:hover {
      transform: translateY(-6px);
      border-color: rgba(245, 200, 66, 0.25);
      box-shadow: 0 12px 30px rgba(0,0,0,0.4), 0 0 0 1px rgba(245, 200, 66, 0.1);
      background: rgba(255, 215, 0, 0.02);
    }

    .stat-card .number {
      font-size: 34px;
      font-weight: 800;
      color: #f5c842;
      letter-spacing: -0.5px;
      text-shadow: 0 2px 8px rgba(245, 200, 66, 0.08);
    }

    .stat-card .number.out-of-stock {
      color: #f87171;
    }

    .stat-card .label {
      color: rgba(255,255,255,0.4);
      font-size: 14px;
      margin-top: 8px;
      font-weight: 500;
      letter-spacing: 0.2px;
    }

    .stat-card .stat-icon {
      font-size: 26px;
      color: #f5c842;
      margin-bottom: 8px;
      display: block;
      opacity: 0.75;
    }

    /* ----- CHARTS · yellow border glow ----- */
    .charts-grid {
      display: grid;
      grid-template-columns: 1fr;
      gap: 28px;
      margin-bottom: 34px;
    }

    .chart-box {
      background: rgba(255,255,255,0.02);
      padding: 26px 22px;
      border-radius: 18px;
      border: 1px solid rgba(255, 215, 0, 0.04);
      backdrop-filter: blur(6px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.25);
      transition: border 0.2s;
    }

    .chart-box:hover {
      border-color: rgba(245, 200, 66, 0.12);
    }

    .chart-box h3 {
      color: #eef2f6;
      margin-bottom: 18px;
      font-size: 17px;
      font-weight: 600;
      letter-spacing: -0.2px;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .chart-box h3 i {
      color: #f5c842;
    }

    .chart-box canvas {
      width: 100% !important;
      height: 240px !important;
    }

    /* ----- ORDERS TABLE · yellow accents ----- */
    .orders-table {
      background: rgba(255,255,255,0.02);
      padding: 26px 24px;
      border-radius: 18px;
      border: 1px solid rgba(255, 215, 0, 0.04);
      backdrop-filter: blur(6px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.25);
    }

    .orders-table .table-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 22px;
      flex-wrap: wrap;
      gap: 12px;
    }

    .orders-table .table-header h3 {
      color: #eef2f6;
      font-size: 19px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .orders-table .table-header h3 i {
      color: #f5c842;
    }

    .orders-table .table-header .refresh-btn {
      background: rgba(245, 200, 66, 0.08);
      color: #f5c842;
      border: 1px solid rgba(245, 200, 66, 0.08);
      padding: 8px 20px;
      border-radius: 40px;
      cursor: pointer;
      transition: all 0.2s ease;
      font-weight: 500;
      font-size: 13px;
      backdrop-filter: blur(4px);
      display: inline-flex;
      align-items: center;
      gap: 8px;
    }

    .orders-table .table-header .refresh-btn:hover {
      background: rgba(245, 200, 66, 0.16);
      border-color: rgba(245, 200, 66, 0.2);
      transform: scale(1.02);
    }

    .orders-table .table-header .refresh-btn i {
      font-size: 14px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th {
      text-align: left;
      padding: 14px 12px;
      color: rgba(255,255,255,0.3);
      font-weight: 500;
      border-bottom: 1px solid rgba(255, 215, 0, 0.04);
      font-size: 12px;
      text-transform: uppercase;
      letter-spacing: 0.6px;
    }

    td {
      padding: 16px 12px;
      color: rgba(255,255,255,0.8);
      border-bottom: 1px solid rgba(255,255,255,0.02);
      font-size: 14px;
      vertical-align: middle;
    }

    tr:last-child td {
      border-bottom: none;
    }

    tr:hover td {
      background: rgba(245, 200, 66, 0.02);
    }

    .status-badge {
      padding: 5px 16px;
      border-radius: 30px;
      font-size: 12px;
      font-weight: 600;
      display: inline-block;
      letter-spacing: 0.2px;
      backdrop-filter: blur(4px);
      transition: all 0.3s ease;
    }

    .status-badge.pending {
      background: rgba(245, 200, 66, 0.12);
      color: #f5c842;
      border: 1px solid rgba(245, 200, 66, 0.08);
    }

    .status-badge.processing {
      background: rgba(99, 102, 241, 0.08);
      color: #a5b4fc;
      border: 1px solid rgba(165, 180, 252, 0.06);
    }

    .status-badge.shipped {
      background: rgba(56, 189, 248, 0.08);
      color: #38bdf8;
      border: 1px solid rgba(56, 189, 248, 0.06);
    }

    .status-badge.delivered {
      background: rgba(52, 211, 153, 0.08);
      color: #34d399;
      border: 1px solid rgba(52, 211, 153, 0.06);
    }

    .status-badge.completed {
      background: rgba(52, 211, 153, 0.12);
      color: #34d399;
      border: 1px solid rgba(52, 211, 153, 0.08);
    }

    .status-badge.cancelled {
      background: rgba(248, 113, 113, 0.08);
      color: #f87171;
      border: 1px solid rgba(248, 113, 113, 0.06);
    }

    .status-badge.refunded {
      background: rgba(251, 146, 60, 0.08);
      color: #fb923c;
      border: 1px solid rgba(251, 146, 60, 0.06);
    }

    .btn-view {
      background: rgba(245, 200, 66, 0.08);
      color: #f5c842;
      border: 1px solid rgba(245, 200, 66, 0.08);
      padding: 6px 18px;
      border-radius: 40px;
      cursor: pointer;
      transition: all 0.2s ease;
      font-weight: 500;
      font-size: 12px;
      backdrop-filter: blur(4px);
      text-decoration: none;
      display: inline-block;
    }

    .btn-view:hover {
      background: rgba(245, 200, 66, 0.16);
      border-color: rgba(245, 200, 66, 0.2);
      transform: scale(1.02);
      box-shadow: 0 0 16px rgba(245, 200, 66, 0.05);
    }

    .order-id {
      color: #f5c842;
      font-weight: 700;
      letter-spacing: -0.2px;
    }

    .customer-name {
      font-weight: 500;
      color: rgba(255,255,255,0.9);
    }

    .order-total {
      color: #f5c842;
      font-weight: 700;
    }

    /* Status Update Select */
    .status-select {
      background: rgba(255,255,255,0.05);
      color: #eef2f6;
      border: 1px solid rgba(255, 215, 0, 0.08);
      border-radius: 8px;
      padding: 4px 10px;
      font-size: 12px;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s;
      font-family: 'Inter', sans-serif;
    }

    .status-select:focus {
      outline: none;
      border-color: #f5c842;
      box-shadow: 0 0 0 3px rgba(245, 200, 66, 0.1);
    }

    .status-select option {
      background: #1a1a2e;
      color: #eef2f6;
    }

    /* Toast Notification */
    .toast {
      position: fixed;
      top: 20px;
      right: 20px;
      padding: 16px 24px;
      border-radius: 12px;
      color: #fff;
      font-weight: 500;
      z-index: 9999;
      opacity: 0;
      transform: translateY(-20px);
      transition: all 0.3s ease;
      box-shadow: 0 8px 30px rgba(0,0,0,0.3);
      backdrop-filter: blur(10px);
    }

    .toast.show {
      opacity: 1;
      transform: translateY(0);
    }

    .toast.success {
      background: rgba(52, 211, 153, 0.15);
      border: 1px solid rgba(52, 211, 153, 0.2);
      color: #34d399;
    }

    .toast.error {
      background: rgba(248, 113, 113, 0.15);
      border: 1px solid rgba(248, 113, 113, 0.2);
      color: #f87171;
    }

    .toast .toast-icon {
      margin-right: 10px;
    }

    /* Loading Spinner */
    .spinner {
      display: inline-block;
      width: 16px;
      height: 16px;
      border: 2px solid rgba(245, 200, 66, 0.1);
      border-top-color: #f5c842;
      border-radius: 50%;
      animation: spin 0.6s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    /* ----- RESPONSIVE ----- */
    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }
      .charts-grid {
        grid-template-columns: 1fr;
      }
      .stats-grid {
        grid-template-columns: 1fr 1fr;
      }
      table {
        font-size: 12px;
      }
      th, td {
        padding: 8px 6px;
      }
      .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
      }
      .orders-table .table-header {
        flex-direction: column;
        align-items: flex-start;
      }
    }

    @media (max-width: 480px) {
      .stats-grid {
        grid-template-columns: 1fr;
      }
      .page-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
      }
      .page-header h1 {
        font-size: 22px;
      }
      .main-content {
        padding: 20px 16px;
      }
      .orders-table {
        padding: 16px;
        overflow-x: auto;
      }
      .orders-table table {
        font-size: 11px;
        min-width: 600px;
      }
      th, td {
        padding: 6px 4px;
      }
    }
  </style>
</head>
<body>
<div class="admin-wrapper">
  <!-- SIDEBAR -->
  <nav class="sidebar">
    <div class="sidebar-logo"><i class="fas fa-bolt" style="color: #f5c842;"></i> E-<span>Shop</span></div>
    <ul class="sidebar-menu">
      <li><a href="{{ route('admin.dashboard') }}" class="active"><i class="fas fa-chart-pie"></i> Dashboard</a></li>
      <li><a href="{{ route('admin.products.index') }}"><i class="fas fa-box"></i> Products</a></li>
      <li><a href="{{ route('admin.categories.index') }}"><i class="fas fa-tags"></i> Categories</a></li>
      <li><a href="{{ route('admin.orders.index') }}"><i class="fas fa-shopping-cart"></i> Orders</a></li>
      <li><a href="{{ route('admin.users.index') }}"><i class="fas fa-users"></i> Users</a></li>
      <li class="logout"><a href="{{ route('admin.logout') }}"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
  </nav>

  <!-- MAIN -->
  <main class="main-content">
    <!-- HEADER -->
    <div class="page-header">
      <h1>📊 <span>Dashboard</span> · yellow</h1>
      <div class="admin-info">
        <span>{{ Auth::user()->name ?? 'Admin' }}</span>
        <div class="avatar">{{ substr(Auth::user()->name ?? 'A', 0, 1) }}</div>
      </div>
    </div>

    <!-- STATS -->
    <div class="stats-grid">
      <div class="stat-card">
        <span class="stat-icon"><i class="fas fa-users"></i></span>
        <div class="number">{{ $totalUsers ?? 0 }}</div>
        <div class="label">Total Users</div>
      </div>
      <div class="stat-card">
        <span class="stat-icon"><i class="fas fa-box"></i></span>
        <div class="number">{{ $totalProducts ?? 0 }}</div>
        <div class="label">Total Products</div>
      </div>
      <div class="stat-card">
        <span class="stat-icon"><i class="fas fa-shopping-cart"></i></span>
        <div class="number">{{ $totalOrders ?? 0 }}</div>
        <div class="label">Total Orders</div>
      </div>
      <div class="stat-card">
        <span class="stat-icon"><i class="fas fa-dollar-sign"></i></span>
        <div class="number">${{ number_format($totalRevenue ?? 0, 2) }}</div>
        <div class="label">Revenue</div>
      </div>
      <div class="stat-card">
        <span class="stat-icon"><i class="fas fa-exclamation-triangle"></i></span>
        <div class="number out-of-stock">{{ $outOfStock ?? 0 }}</div>
        <div class="label">Out of Stock</div>
      </div>
    </div>

    <!-- CHARTS - Sales Overview only -->
    <div class="charts-grid">
      <div class="chart-box">
        <h3><i class="fas fa-chart-line"></i> Sales Overview</h3>
        <canvas id="salesChart"></canvas>
      </div>
    </div>

    <!-- ORDERS TABLE -->
    <div class="orders-table">
      <div class="table-header">
        <h3><i class="fas fa-truck"></i> Recent Orders</h3>
        <button class="refresh-btn" onclick="refreshOrders()">
          <i class="fas fa-sync-alt"></i> Refresh
        </button>
      </div>
      <table>
        <thead>
          <tr>
            <th>Order #</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Date</th>
            <th style="text-align:center;">Action</th>
          </tr>
        </thead>
        <tbody id="ordersTableBody">
          @forelse($recentOrders ?? [] as $order)
          <tr data-order-id="{{ $order->id }}" id="order-row-{{ $order->id }}">
            <td><span class="order-id">#{{ $order->order_number ?? $order->id }}</span></td>
            <td><span class="customer-name">{{ $order->user->name ?? 'Guest' }}</span></td>
            <td><span class="order-total">${{ number_format($order->total, 2) }}</span></td>
            <td>
              <select class="status-select" onchange="updateStatus({{ $order->id }}, this.value)">
                <option value="pending" {{ $order->order_status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="processing" {{ $order->order_status == 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="shipped" {{ $order->order_status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                <option value="delivered" {{ $order->order_status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="completed" {{ $order->order_status == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ $order->order_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                <option value="refunded" {{ $order->order_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
              </select>
              <span class="status-badge {{ $order->order_status }}" id="status-badge-{{ $order->id }}">
                {{ ucfirst($order->order_status) }}
              </span>
            </td>
            <td>{{ $order->created_at->format('M d, Y') }}</td>
            <td style="text-align:center;">
              <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-view">
                <i class="fas fa-eye"></i> View
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" style="text-align:center; color: rgba(255,255,255,0.2); padding: 40px;">
              <i class="fas fa-inbox" style="font-size: 32px; display:block; margin-bottom: 12px; color: rgba(255,255,255,0.1);"></i>
              No orders found
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </main>
</div>

<!-- Toast Notification -->
<div id="toast" class="toast">
  <span class="toast-icon"><i class="fas fa-check-circle"></i></span>
  <span id="toastMessage">Status updated successfully!</span>
</div>

<script>
  // ----- sales chart (line) -----
  document.addEventListener('DOMContentLoaded', function() {
    // Prepare data with fallback values
    var salesLabels = @json($salesLabels ?? []);
    var salesValues = @json($salesValues ?? []);

    // If no data, use default values
    if (!salesLabels.length || !salesValues.length) {
      salesLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
      salesValues = [2800, 4100, 3700, 5200, 6100, 7800];
    }

    var yellow = '#f5c842';
    var salesCtx = document.getElementById('salesChart');

    if (salesCtx) {
      new Chart(salesCtx, {
        type: 'line',
        data: {
          labels: salesLabels,
          datasets: [{
            label: 'Sales ($)',
            data: salesValues,
            borderColor: yellow,
            backgroundColor: 'rgba(245, 200, 66, 0.04)',
            fill: true,
            tension: 0.4,
            borderWidth: 3,
            pointBackgroundColor: yellow,
            pointBorderColor: '#12121f',
            pointBorderWidth: 2,
            pointRadius: 5,
            pointHoverRadius: 7,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: {
              labels: {
                color: 'rgba(255,255,255,0.4)',
                font: { size: 12, weight: '500' }
              }
            }
          },
          scales: {
            x: {
              ticks: { color: 'rgba(255,255,255,0.2)', font: { size: 11 } },
              grid: { color: 'rgba(255,255,255,0.02)', drawBorder: false }
            },
            y: {
              ticks: { color: 'rgba(255,255,255,0.2)', font: { size: 11 } },
              grid: { color: 'rgba(255,255,255,0.02)', drawBorder: false }
            }
          },
          interaction: { intersect: false, mode: 'index' }
        }
      });
    }
  });

  // ----- Update Order Status via AJAX -----
  function updateStatus(orderId, newStatus) {
    // Show loading state
    var select = document.querySelector(`#order-row-${orderId} .status-select`);
    var badge = document.getElementById(`status-badge-${orderId}`);

    // Disable select while updating
    select.disabled = true;

    // Add loading spinner
    var originalText = badge.textContent;
    badge.innerHTML = '<span class="spinner"></span>';

    // Send AJAX request
    $.ajax({
      url: `/admin/orders/${orderId}/status`,
      method: 'PUT',
      data: {
        _token: '{{ csrf_token() }}',
        status: newStatus
      },
      success: function(response) {
        // Update badge with new status
        badge.className = `status-badge ${newStatus}`;
        badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);

        // Show success toast
        showToast('Order status updated to ' + newStatus.charAt(0).toUpperCase() + newStatus.slice(1) + ' successfully!', 'success');

        // Re-enable select
        select.disabled = false;
      },
      error: function(xhr) {
        // Revert to previous status
        var previousStatus = select.dataset.previousStatus || 'pending';
        select.value = previousStatus;

        // Show error toast
        showToast('Failed to update order status. Please try again.', 'error');

        // Re-enable select
        select.disabled = false;

        // Reset badge
        badge.className = `status-badge ${previousStatus}`;
        badge.textContent = previousStatus.charAt(0).toUpperCase() + previousStatus.slice(1);

        console.error('Status update failed:', xhr.responseText);
      }
    });
  }

  // ----- Refresh Orders -----
  function refreshOrders() {
    var refreshBtn = document.querySelector('.refresh-btn');
    refreshBtn.innerHTML = '<span class="spinner"></span> Loading...';
    refreshBtn.disabled = true;

    $.ajax({
      url: '{{ route("admin.dashboard") }}',
      method: 'GET',
      data: {
        refresh: true
      },
      success: function(response) {
        // Reload the page to get fresh data
        location.reload();
      },
      error: function(xhr) {
        showToast('Failed to refresh orders. Please try again.', 'error');
        refreshBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Refresh';
        refreshBtn.disabled = false;
        console.error('Refresh failed:', xhr.responseText);
      }
    });
  }

  // ----- Toast Notification -----
  function showToast(message, type = 'success') {
    var toast = document.getElementById('toast');
    var toastMessage = document.getElementById('toastMessage');

    // Set message
    toastMessage.textContent = message;

    // Set type
    toast.className = `toast ${type}`;

    // Set icon
    var icon = toast.querySelector('.toast-icon i');
    if (type === 'success') {
      icon.className = 'fas fa-check-circle';
    } else if (type === 'error') {
      icon.className = 'fas fa-exclamation-circle';
    }

    // Show toast
    toast.classList.add('show');

    // Auto hide after 3 seconds
    clearTimeout(toast._timeout);
    toast._timeout = setTimeout(function() {
      toast.classList.remove('show');
    }, 3000);
  }

  // ----- Store previous status on select change -----
  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.status-select').forEach(function(select) {
      select.dataset.previousStatus = select.value;
      select.addEventListener('change', function() {
        this.dataset.previousStatus = this.value;
      });
    });
  });

  // ----- Auto-refresh orders every 30 seconds -----
  setInterval(function() {
    // Only auto-refresh if the page is visible
    if (!document.hidden) {
      $.ajax({
        url: '{{ route("admin.dashboard") }}',
        method: 'GET',
        data: {
          refresh: true
        },
        success: function(response) {
          // Reload the page silently
          location.reload();
        }
      });
    }
  }, 30000);
</script>
</body>
</html>
