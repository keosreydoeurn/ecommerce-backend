<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Log everything
            Log::info('Order request received', [
                'all' => $request->all(),
                'headers' => $request->headers->all(),
                'user' => Auth::id()
            ]);

            $user = Auth::user();
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized'
                ], 401);
            }

            $shipping_address = $request->input('shipping_address');
            $payment_method = $request->input('payment_method');

            if (empty($shipping_address) || empty($payment_method)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Shipping address and payment method are required',
                    'errors' => [
                        'shipping_address' => ['The shipping address field is required.'],
                        'payment_method' => ['The payment method field is required.']
                    ]
                ], 422);
            }

            // Get cart
            $cart = Cart::with('items.product')
                ->where('user_id', $user->id)
               ->first();

            if (!$cart || $cart->items->count() == 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart is empty'
                ], 422);
            }

            // Calculate totals
            $subtotal = 0;
            foreach ($cart->items as $item) {
                $subtotal += $item->price * $item->quantity;
            }
            $tax = $subtotal * 0.1;
            $shippingCost = 5.00;
            $total = $subtotal + $tax + $shippingCost;

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'ORD-' . strtoupper(uniqid()),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'shipping_cost' => $shippingCost,
                'discount' => 0,
                'total' => $total,
                'total_amount' => $total,
                'payment_method' => $payment_method,
                'payment_status' => 'pending',
                'order_status' => 'pending',
                'status' => 'pending',
                'shipping_address' => $shipping_address,
                'billing_address' => $shipping_address
            ]);

            // Create order items
            foreach ($cart->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'total' => $item->price * $item->quantity
                ]);
            }

            // Clear cart
            $cart->items()->delete();
            $cart->total = 0;
            $cart->items_count = 0;
            $cart->save();

            Log::info('Order created successfully', ['order_id' => $order->id]);

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'data' => $order->load('items')
            ], 201);

        } catch (\Exception $e) {
            Log::error('Order error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function index()
    {
        try {
            $orders = Order::where('user_id', Auth::id())
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $orders
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        try {
            $order = Order::with('items.product')
                ->where('user_id', Auth::id())
                ->where('id', $id)
                ->first();

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $order
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}