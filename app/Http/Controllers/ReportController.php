<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Purchase;
use App\Models\Vendor;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function stock(Request $request)
    {
        $query = Product::with(['category']);

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by stock status
        if ($request->has('stock_status')) {
            if ($request->stock_status === 'low') {
                $query->whereRaw('current_stock <= low_stock_threshold');
            } elseif ($request->stock_status === 'out') {
                $query->where('current_stock', 0);
            } elseif ($request->stock_status === 'available') {
                $query->where('current_stock', '>', 0);
            }
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->orderBy('current_stock', 'asc')->paginate(20);
        $categories = Category::where('parent_id', '!=', null)->get();

        // Summary statistics
        $totalProducts = Product::count();
        $lowStockProducts = Product::whereRaw('current_stock <= low_stock_threshold')->count();
        $outOfStockProducts = Product::where('current_stock', 0)->count();
        $totalStockValue = Product::sum(DB::raw('current_stock * selling_price'));

        return view('reports.stock', compact('products', 'categories', 'totalProducts', 'lowStockProducts', 'outOfStockProducts', 'totalStockValue'));
    }

    public function orders(Request $request)
    {
        $query = Order::with(['items.product', 'user']);

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('order_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('order_date', '<=', $request->date_to . ' 23:59:59');
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }



        $orders = $query->orderBy('order_date', 'desc')->paginate(20);

        // Summary statistics
        $totalOrders = $query->count();
        $totalRevenue = $query->sum('total_amount');
        $pendingOrders = Order::where('order_status', 'pending')->count();
        $completedOrders = Order::where('order_status', 'completed')->count();

        // Monthly revenue chart data
        $monthlyRevenue = Order::where('order_status', 'completed')
            ->selectRaw('MONTH(order_date) as month, SUM(total_amount) as revenue')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('reports.orders', compact('orders', 'totalOrders', 'totalRevenue', 'pendingOrders', 'completedOrders', 'monthlyRevenue'));
    }

    public function vendors(Request $request)
    {
        $query = Vendor::withCount('purchases')
            ->withSum('purchases', 'total_amount');

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $vendors = $query->orderBy('purchases_count', 'desc')->paginate(20);

        // Summary statistics
        $totalVendors = Vendor::count();
        $activeVendors = Vendor::where('status', 'active')->count();
        $totalPurchases = Purchase::count();
        $totalPurchaseAmount = Purchase::sum('total_amount');

        // Top vendors by purchase amount
        $topVendors = Vendor::withSum('purchases', 'total_amount')
            ->withCount('purchases')
            ->orderBy('purchases_sum_total_amount', 'desc')
            ->take(10)
            ->get();

        return view('reports.vendors', compact('vendors', 'totalVendors', 'activeVendors', 'totalPurchases', 'totalPurchaseAmount', 'topVendors'));
    }

    public function dashboard()
    {
        // Overall statistics
        $totalProducts = Product::count();
        $totalOrders = Order::count();
        $totalPurchases = Purchase::count();
        $totalVendors = Vendor::count();

        // Financial statistics
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        $totalPurchaseAmount = Purchase::sum('total_amount');
        $grossProfit = $totalRevenue - $totalPurchaseAmount;

        // Stock statistics
        $lowStockProducts = Product::whereRaw('current_stock <= low_stock_threshold')->count();
        $outOfStockProducts = Product::where('current_stock', 0)->count();
        $totalStockValue = Product::sum(DB::raw('current_stock * selling_price'));

        // Recent activity
        $recentOrders = Order::with(['product', 'user'])
            ->orderBy('order_date', 'desc')
            ->take(5)
            ->get();

        $recentPurchases = Purchase::with(['product', 'vendor'])
            ->orderBy('order_date', 'desc')
            ->take(5)
            ->get();

        // Monthly trends
        $monthlyOrders = Order::selectRaw('MONTH(order_date) as month, COUNT(*) as count')
            ->whereYear('order_date', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        $monthlyRevenue = Order::selectRaw('MONTH(order_date) as month, SUM(total_amount) as revenue')
            ->where('status', 'completed')
            ->whereYear('order_date', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('reports.dashboard', compact(
            'totalProducts', 'totalOrders', 'totalPurchases', 'totalVendors',
            'totalRevenue', 'totalPurchaseAmount', 'grossProfit',
            'lowStockProducts', 'outOfStockProducts', 'totalStockValue',
            'recentOrders', 'recentPurchases', 'monthlyOrders', 'monthlyRevenue'
        ));
    }
}
