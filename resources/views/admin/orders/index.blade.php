@extends('admin.layouts.app')

@section('title', 'Orders')

@section('content')
<style>
    .orders-container {
        background: #f0f2f7;
        min-height: 100vh;
        padding: 20px 0;
    }

    .orders-container .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding: 20px 28px;
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
    }

    .orders-container .page-header h2 {
        color: #1a1a2e;
        font-size: 26px;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .orders-container .page-header h2 i {
        color: #f5c842;
    }

    .orders-container .page-header .total-badge {
        background: linear-gradient(135deg, #f5c842, #d4a82c);
        color: #ffffff;
        padding: 8px 20px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 14px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .orders-container .page-header .total-badge i {
        font-size: 16px;
    }

    .orders-container .page-header .header-actions {
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .orders-container .page-header .btn-refresh {
        background: #f3f4f6;
        color: #6b7280;
        border: 1px solid #e5e7eb;
        padding: 10px 20px;
        border-radius: 10px;
        font-weight: 500;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .orders-container .page-header .btn-refresh:hover {
        background: #e5e7eb;
        transform: translateY(-2px);
    }

    /* Alert Styles */
    .orders-container .alert {
        padding: 16px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
        border: none;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .orders-container .alert-success {
        background: rgba(52, 211, 153, 0.12);
        color: #059669;
        border-left: 4px solid #34d399;
    }

    .orders-container .alert-success i {
        font-size: 20px;
    }

    /* Table Card */
    .orders-container .table-card {
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        overflow: hidden;
        padding: 20px;
    }

    .orders-container .table-card .table-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .orders-container .table-card .table-toolbar .search-box {
        position: relative;
        flex: 1;
        max-width: 300px;
    }

    .orders-container .table-card .table-toolbar .search-box input {
        width: 100%;
        padding: 10px 16px 10px 42px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #1a1a2e;
        background: #f9fafb;
        transition: all 0.3s;
    }

    .orders-container .table-card .table-toolbar .search-box input:focus {
        border-color: #f5c842;
        box-shadow: 0 0 0 4px rgba(245, 200, 66, 0.08);
        background: #ffffff;
        outline: none;
    }

    .orders-container .table-card .table-toolbar .search-box i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #9ca3af;
    }

    .orders-container .table-card .table-toolbar .filter-group {
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .orders-container .table-card .table-toolbar .filter-group select {
        padding: 10px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #1a1a2e;
        background: #f9fafb;
        transition: all 0.3s;
        cursor: pointer;
    }

    .orders-container .table-card .table-toolbar .filter-group select:focus {
        border-color: #f5c842;
        box-shadow: 0 0 0 4px rgba(245, 200, 66, 0.08);
        outline: none;
    }

    /* Table Styles */
    .orders-container .table {
        margin-bottom: 0;
        width: 100%;
        border-collapse: collapse;
    }

    .orders-container .table thead th {
        background: #f8f9fc;
        color: #6b7280;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e5e7eb;
        padding: 14px 16px;
        white-space: nowrap;
    }

    .orders-container .table tbody td {
        padding: 14px 16px;
        color: #1a1a2e;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }

    .orders-container .table tbody tr:hover td {
        background: #f8f9fc;
    }

    .orders-container .table tbody tr:last-child td {
        border-bottom: none;
    }

    .orders-container .table .order-number {
        color: #f5c842;
        font-weight: 700;
        font-size: 14px;
    }

    .orders-container .table .customer-name {
        font-weight: 500;
        color: #1a1a2e;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .orders-container .table .customer-name .avatar-sm {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: linear-gradient(135deg, #f5c842, #d4a82c);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 12px;
        color: #ffffff;
        flex-shrink: 0;
    }

    .orders-container .table .total-amount {
        color: #f5c842;
        font-weight: 700;
    }

    .orders-container .table .items-count {
        background: #f3f4f6;
        color: #6b7280;
        padding: 2px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Status Badges */
    .status-badge {
        padding: 5px 16px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        letter-spacing: 0.2px;
    }

    .status-badge i {
        font-size: 12px;
    }

    .status-badge.pending {
        background: rgba(245, 200, 66, 0.12);
        color: #d97706;
    }

    .status-badge.processing {
        background: rgba(99, 102, 241, 0.08);
        color: #6366f1;
    }

    .status-badge.shipped {
        background: rgba(56, 189, 248, 0.08);
        color: #0ea5e9;
    }

    .status-badge.completed {
        background: rgba(52, 211, 153, 0.12);
        color: #059669;
    }

    .status-badge.cancelled {
        background: rgba(239, 68, 68, 0.08);
        color: #dc2626;
    }

    /* Action Buttons */
    .orders-container .action-buttons {
        display: flex;
        gap: 6px;
        align-items: center;
    }

    .orders-container .btn-action {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
    }

    .orders-container .btn-action.view {
        background: rgba(245, 200, 66, 0.08);
        color: #d97706;
    }

    .orders-container .btn-action.view:hover {
        background: rgba(245, 200, 66, 0.16);
        transform: scale(1.05);
    }

    .orders-container .btn-action.delete {
        background: rgba(239, 68, 68, 0.08);
        color: #dc2626;
    }

    .orders-container .btn-action.delete:hover {
        background: rgba(239, 68, 68, 0.16);
        transform: scale(1.05);
    }

    /* DataTables Overrides */
    .orders-container .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 6px 14px;
        border-radius: 8px;
        border: 1px solid #e5e7eb !important;
        color: #6b7280 !important;
        background: #ffffff !important;
        margin: 0 3px;
    }

    .orders-container .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        background: linear-gradient(135deg, #f5c842, #d4a82c) !important;
        color: #ffffff !important;
        border-color: #f5c842 !important;
    }

    .orders-container .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f3f4f6 !important;
        color: #1a1a2e !important;
        border-color: #d1d5db !important;
    }

    .orders-container .dataTables_wrapper .dataTables_filter input {
        padding: 8px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #1a1a2e;
        background: #f9fafb;
        transition: all 0.3s;
    }

    .orders-container .dataTables_wrapper .dataTables_filter input:focus {
        border-color: #f5c842;
        box-shadow: 0 0 0 4px rgba(245, 200, 66, 0.08);
        background: #ffffff;
        outline: none;
    }

    .orders-container .dataTables_wrapper .dataTables_length select {
        padding: 8px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #1a1a2e;
        background: #f9fafb;
    }

    .orders-container .dataTables_wrapper .dataTables_info {
        color: #6b7280;
        font-size: 14px;
        padding-top: 16px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .orders-container .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
            padding: 16px 20px;
        }

        .orders-container .page-header h2 {
            font-size: 22px;
        }

        .orders-container .table-card {
            padding: 12px;
            overflow-x: auto;
        }

        .orders-container .table-card .table-toolbar {
            flex-direction: column;
            align-items: stretch;
        }

        .orders-container .table-card .table-toolbar .search-box {
            max-width: 100%;
        }

        .orders-container .table-card .table-toolbar .filter-group {
            flex-wrap: wrap;
        }

        .orders-container .table-card .table-toolbar .filter-group select {
            flex: 1;
            min-width: 120px;
        }

        .orders-container .table thead th,
        .orders-container .table tbody td {
            padding: 10px 12px;
            font-size: 13px;
        }

        .orders-container .action-buttons {
            flex-direction: column;
            gap: 4px;
        }

        .orders-container .dataTables_wrapper .dataTables_filter {
            width: 100%;
        }

        .orders-container .dataTables_wrapper .dataTables_filter input {
            width: 100%;
        }

        .orders-container .dataTables_wrapper .dataTables_length {
            margin-bottom: 10px;
        }
    }

    @media (max-width: 480px) {
        .orders-container .page-header h2 {
            font-size: 20px;
        }

        .orders-container .page-header .total-badge {
            font-size: 12px;
            padding: 6px 14px;
        }

        .orders-container .table thead th,
        .orders-container .table tbody td {
            padding: 8px 10px;
            font-size: 12px;
        }

        .orders-container .btn-action {
            width: 30px;
            height: 30px;
            font-size: 12px;
        }
    }
</style>

<div class="orders-container">
    <!-- Page Header -->
    <div class="page-header">
        <h2>
            <i class="fas fa-shopping-cart"></i> Orders
            <span class="total-badge">
                <i class="fas fa-chart-bar"></i> Total: {{ $orders->count() }}
            </span>
        </h2>
        <div class="header-actions">
            <a href="{{ route('admin.orders.index') }}" class="btn-refresh">
                <i class="fas fa-sync-alt"></i> Refresh
            </a>
        </div>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i>
            {{ session('success') }}
        </div>
    @endif

    <!-- Orders Table -->
    <div class="table-card">
        <div class="table-toolbar">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="tableSearch" placeholder="Search orders...">
            </div>
            <div class="filter-group">
                <select id="statusFilter">
                    <option value="">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
                <select id="dateFilter">
                    <option value="">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                    <option value="year">This Year</option>
                </select>
            </div>
        </div>

        <table class="table table-hover" id="ordersTable">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Items</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th style="text-align:center;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr>
                    <td><span class="order-number">{{ $order->order_number }}</span></td>
                    <td>
                        <div class="customer-name">
                            <div class="avatar-sm">{{ substr($order->user->name, 0, 1) }}</div>
                            {{ $order->user->name }}
                        </div>
                    </td>
                    <td><span class="total-amount">${{ number_format($order->total, 2) }}</span></td>
                    <td><span class="items-count">{{ $order->items->count() }}</span></td>
                    <td>
                        <span class="status-badge {{ $order->status }}">
                            <i class="fas
                                {{ $order->status == 'pending' ? 'fa-clock' : '' }}
                                {{ $order->status == 'processing' ? 'fa-spinner' : '' }}
                                {{ $order->status == 'shipped' ? 'fa-truck' : '' }}
                                {{ $order->status == 'completed' ? 'fa-check-circle' : '' }}
                                {{ $order->status == 'cancelled' ? 'fa-times-circle' : '' }}
                            "></i>
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                    <td style="text-align:center;">
                        <div class="action-buttons" style="justify-content:center;">
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-action view" title="View Order">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" class="d-inline delete-form" style="margin:0;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action delete" title="Delete Order">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize DataTable
        var table = $('#ordersTable').DataTable({
            order: [[5, 'desc']],
            pageLength: 10,
            responsive: true,
            language: {
                search: "Search:",
                lengthMenu: "Show _MENU_ entries",
                info: "Showing _START_ to _END_ of _TOTAL_ orders",
                infoEmpty: "No orders found",
                infoFiltered: "(filtered from _MAX_ total orders)"
            }
        });

        // Custom search
        $('#tableSearch').on('keyup', function() {
            table.search(this.value).draw();
        });

        // Status filter
        $('#statusFilter').on('change', function() {
            var status = this.value;
            if (status === '') {
                table.columns(4).search('').draw();
            } else {
                table.columns(4).search(status, true, false).draw();
            }
        });

        // Date filter
        $('#dateFilter').on('change', function() {
            var filter = this.value;
            var now = new Date();
            var startDate = null;

            if (filter === 'today') {
                startDate = new Date(now.getFullYear(), now.getMonth(), now.getDate());
            } else if (filter === 'week') {
                startDate = new Date(now);
                startDate.setDate(now.getDate() - 7);
            } else if (filter === 'month') {
                startDate = new Date(now.getFullYear(), now.getMonth() - 1, now.getDate());
            } else if (filter === 'year') {
                startDate = new Date(now.getFullYear() - 1, now.getMonth(), now.getDate());
            }

            if (startDate) {
                $.fn.dataTable.ext.search.push(function(settings, data) {
                    var date = new Date(data[5]);
                    return date >= startDate;
                });
                table.draw();
                $.fn.dataTable.ext.search.pop();
            } else {
                table.draw();
            }
        });

        // Delete confirmation
        $('.delete-form').on('submit', function(e) {
            e.preventDefault();
            if (confirm('⚠️ Are you sure you want to delete this order?\nThis action cannot be undone.')) {
                this.submit();
            }
        });
    });
</script>
@endpush
@endsection
