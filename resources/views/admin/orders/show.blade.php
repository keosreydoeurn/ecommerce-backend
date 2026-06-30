@extends('admin.layouts.app')

@section('title', 'Order Details')

@section('content')
<style>
    .order-details-container {
        background: #f0f2f7;
        min-height: 100vh;
        padding: 20px 0;
    }

    .order-details-container .page-header {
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

    .order-details-container .page-header h2 {
        color: #1a1a2e;
        font-size: 26px;
        font-weight: 700;
        margin: 0;
    }

    .order-details-container .page-header h2 i {
        color: #f5c842;
        margin-right: 10px;
    }

    .order-details-container .page-header .btn-back {
        background: #f3f4f6;
        color: #6b7280;
        border: 1px solid #e5e7eb;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 500;
        transition: all 0.3s;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .order-details-container .page-header .btn-back:hover {
        background: #e5e7eb;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    .order-details-container .card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.03);
        transition: all 0.3s;
        margin-bottom: 20px;
    }

    .order-details-container .card:hover {
        box-shadow: 0 4px 20px rgba(0,0,0,0.06);
    }

    .order-details-container .card-header {
        background: #ffffff;
        border-bottom: 2px solid #f5c842;
        padding: 18px 24px;
        border-radius: 16px 16px 0 0;
    }

    .order-details-container .card-header h5 {
        color: #1a1a2e;
        font-weight: 600;
        margin: 0;
        font-size: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .order-details-container .card-header h5 i {
        color: #f5c842;
    }

    .order-details-container .card-body {
        padding: 24px;
    }

    .order-details-container .card-body p {
        margin-bottom: 10px;
        color: #1a1a2e;
        display: flex;
        align-items: baseline;
        gap: 8px;
    }

    .order-details-container .card-body p strong {
        color: #6b7280;
        font-weight: 600;
        min-width: 100px;
    }

    .order-details-container .card-body .order-number {
        color: #f5c842;
        font-weight: 700;
    }

    .order-details-container .card-body .total-amount {
        color: #f5c842;
        font-size: 18px;
    }

    /* Status Badges */
    .status-badge {
        padding: 5px 16px;
        border-radius: 30px;
        font-size: 12px;
        font-weight: 600;
        display: inline-block;
        letter-spacing: 0.2px;
    }

    .status-badge.pending {
        background: rgba(245, 200, 66, 0.12);
        color: #d97706;
    }

    .status-badge.processing {
        background: rgba(99, 102, 241, 0.08);
        color: #6366f1;
    }

    .status-badge.completed {
        background: rgba(52, 211, 153, 0.12);
        color: #059669;
    }

    .status-badge.cancelled {
        background: rgba(239, 68, 68, 0.08);
        color: #dc2626;
    }

    .status-badge.shipped {
        background: rgba(56, 189, 248, 0.08);
        color: #0ea5e9;
    }

    /* Table Styles */
    .order-details-container .table {
        margin-bottom: 0;
    }

    .order-details-container .table thead th {
        background: #f8f9fc;
        color: #6b7280;
        font-weight: 600;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 16px;
    }

    .order-details-container .table tbody td {
        padding: 14px 16px;
        color: #1a1a2e;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
    }

    .order-details-container .table tbody tr:last-child td {
        border-bottom: none;
    }

    .order-details-container .table tbody tr:hover td {
        background: #f8f9fc;
    }

    .order-details-container .table tfoot th {
        padding: 16px;
        border-top: 2px solid #e5e7eb;
        color: #1a1a2e;
        font-weight: 700;
        font-size: 16px;
    }

    .order-details-container .table tfoot th.text-end {
        color: #6b7280;
        font-weight: 600;
    }

    .order-details-container .table tfoot th:last-child {
        color: #f5c842;
    }

    .order-details-container .product-image {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #e5e7eb;
        margin-right: 12px;
    }

    .order-details-container .product-name {
        display: flex;
        align-items: center;
    }

    /* Form Styles */
    .order-details-container .form-control {
        padding: 12px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        font-size: 14px;
        color: #1a1a2e;
        transition: all 0.3s;
        background: #f9fafb;
    }

    .order-details-container .form-control:focus {
        border-color: #f5c842;
        box-shadow: 0 0 0 4px rgba(245, 200, 66, 0.08);
        background: #ffffff;
        outline: none;
    }

    .order-details-container .btn-yellow {
        background: linear-gradient(135deg, #f5c842, #d4a82c);
        color: #ffffff;
        border: none;
        padding: 12px 32px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
        cursor: pointer;
    }

    .order-details-container .btn-yellow:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(245, 200, 66, 0.3);
    }

    .order-details-container .btn-yellow i {
        margin-right: 8px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .order-details-container .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .order-details-container .page-header h2 {
            font-size: 22px;
        }

        .order-details-container .card-body p {
            flex-direction: column;
            gap: 4px;
        }

        .order-details-container .card-body p strong {
            min-width: auto;
        }

        .order-details-container .table {
            font-size: 13px;
        }

        .order-details-container .table thead th,
        .order-details-container .table tbody td {
            padding: 10px 12px;
        }

        .order-details-container .product-image {
            width: 32px;
            height: 32px;
        }
    }

    @media (max-width: 480px) {
        .order-details-container .page-header {
            padding: 16px 20px;
        }

        .order-details-container .card-header {
            padding: 14px 18px;
        }

        .order-details-container .card-body {
            padding: 18px;
        }

        .order-details-container .table {
            font-size: 12px;
        }

        .order-details-container .table thead th,
        .order-details-container .table tbody td {
            padding: 8px 10px;
        }

        .order-details-container .btn-yellow {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="order-details-container">
    <!-- Page Header -->
    <div class="page-header">
        <h2><i class="fas fa-shopping-bag"></i> Order Details</h2>
        <a href="{{ route('admin.orders.index') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Orders
        </a>
    </div>

    <!-- Order Information & Shipping -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-info-circle"></i> Order Information</h5>
                </div>
                <div class="card-body">
                    <p>
                        <strong><i class="fas fa-hashtag"></i> Order #:</strong>
                        <span class="order-number">{{ $order->order_number }}</span>
                    </p>
                    <p>
                        <strong><i class="fas fa-user"></i> Customer:</strong>
                        {{ $order->user->name }}
                    </p>
                    <p>
                        <strong><i class="fas fa-envelope"></i> Email:</strong>
                        {{ $order->user->email }}
                    </p>
                    <p>
                        <strong><i class="fas fa-dollar-sign"></i> Total:</strong>
                        <span class="total-amount">${{ number_format($order->total_amount, 2) }}</span>
                    </p>
                    <p>
                        <strong><i class="fas fa-tag"></i> Status:</strong>
                        <span class="status-badge {{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                    <p>
                        <strong><i class="fas fa-calendar"></i> Date:</strong>
                        {{ $order->created_at->format('F d, Y H:i') }}
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-shipping-fast"></i> Shipping Information</h5>
                </div>
                <div class="card-body">
                    <p>
                        <strong><i class="fas fa-map-marker-alt"></i> Address:</strong>
                        {{ $order->shipping_address }}
                    </p>
                    <p>
                        <strong><i class="fas fa-city"></i> City:</strong>
                        {{ $order->city }}
                    </p>
                    <p>
                        <strong><i class="fas fa-phone"></i> Phone:</strong>
                        {{ $order->phone }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-list"></i> Order Items</h5>
                </div>
                <div class="card-body" style="padding: 0; overflow-x: auto;">
                    <table class="table" style="margin-bottom: 0;">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="product-name">
                                        @if($item->product->image_url)
                                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="product-image">
                                        @endif
                                        {{ $item->product->name }}
                                    </div>
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format($item->price, 2) }}</td>
                                <td><strong>${{ number_format($item->price * $item->quantity, 2) }}</strong></td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Subtotal:</th>
                                <th>${{ number_format($order->total_amount, 2) }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Update Status -->
    <div class="row mt-3">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-edit"></i> Update Status</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.orders.status', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row align-items-end">
                            <div class="col-md-8">
                                <select class="form-control" name="status">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>
                                        <i class="fas fa-clock"></i> Pending
                                    </option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>
                                        <i class="fas fa-spinner"></i> Processing
                                    </option>
                                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>
                                        <i class="fas fa-truck"></i> Shipped
                                    </option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>
                                        <i class="fas fa-check-circle"></i> Completed
                                    </option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>
                                        <i class="fas fa-times-circle"></i> Cancelled
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn-yellow w-100">
                                    <i class="fas fa-sync-alt"></i> Update Status
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
