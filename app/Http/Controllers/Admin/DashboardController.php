<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Stats
        $totalUsers = User::count();
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total') ?? 0;
        $outOfStock = Product::where('stock_quantity', '<=', 0)->count();

        // Categories for chart
        $categories = Category::withCount('products')->get();

        // Recent Orders with Pagination
        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Sales data for chart (last 6 months)
        $salesData = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(total) as total')
        )
        ->whereYear('created_at', date('Y'))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        $salesLabels = [];
        $salesValues = [];
        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        
        foreach ($salesData as $data) {
            $salesLabels[] = $monthNames[$data->month - 1];
            $salesValues[] = $data->total;
        }

        // Category data for chart
        $categoryData = Category::withCount('products')
            ->get()
            ->map(function($category) {
                return [
                    'name' => $category->name,
                    'count' => $category->products_count
                ];
            });

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'totalRevenue',
            'outOfStock',
            'recentOrders',
            'salesLabels',
            'salesValues',
            'categoryData',
            'categories'
        ));
    }
}