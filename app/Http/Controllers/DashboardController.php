<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Vendor;
use App\Models\User;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isAdmin()) {
            return $this->adminDashboard();
        } else {
            return $this->salespersonDashboard();
        }
    }

    private function adminDashboard()
    {
        // Get sales trend data for last 12 months
        $salesTrend = $this->getSalesTrendData();
        
        $data = [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'total_vendors' => Vendor::count(),
            'total_users' => User::count(),
            'low_stock_products' => Product::lowStock()->count(),
            'pending_purchases' => Purchase::pending()->count(),
            'recent_purchases' => Purchase::with(['vendor'])->latest()->take(10)->get(),
            'low_stock_alerts' => Product::lowStock()->with(['category', 'primaryImage'])->take(10)->get(),
            'sales_trend_data' => $salesTrend,
            'total_revenue' => Order::where('order_status', 'completed')->sum('total_amount'),
            'monthly_revenue' => Order::where('order_status', 'completed')
                ->whereMonth('order_date', now()->month)
                ->whereYear('order_date', now()->year)
                ->sum('total_amount'),
        ];

        return view('dashboard.admin', $data);
    }

    private function salespersonDashboard()
    {
        // Get overall company sales trend data for last 12 months
        $salesTrend = $this->getSalesTrendData();
        
        $data = [
            'total_products' => Product::active()->count(),
            'low_stock_items' => Product::active()->with(['category', 'primaryImage'])->where('current_stock', '<=', 10)->take(10)->get(),
            'my_orders' => Order::count(),
            'recent_orders' => Order::with(['items.product', 'user'])->latest()->take(10)->get(),
            'my_monthly_sales' => Order::where('user_id', Auth::id())
                ->where('order_status', 'completed')
                ->whereMonth('order_date', now()->month)
                ->whereYear('order_date', now()->year)
                ->sum('total_amount'),
            'my_total_sales' => Order::where('user_id', Auth::id())
                ->where('order_status', 'completed')
                ->sum('total_amount'),
            'sales_trend_data' => $salesTrend,
            'total_revenue' => Order::where('order_status', 'completed')->sum('total_amount'),
            'monthly_revenue' => Order::whereMonth('order_date', now()->month)
                ->whereYear('order_date', now()->year)
                ->sum('total_amount'),
        ];

        return view('dashboard.salesperson', $data);
    }
    
    private function getSalesTrendData()
    {
        $months = [];
        $revenues = [];
        $orderCounts = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $monthlyRevenue = Order::where('order_status', 'completed')
                ->whereMonth('order_date', $date->month)
                ->whereYear('order_date', $date->year)
                ->sum('total_amount');
                
            $monthlyOrders = Order::whereMonth('order_date', $date->month)
                ->whereYear('order_date', $date->year)
                ->count();
                
            $revenues[] = (float) $monthlyRevenue;
            $orderCounts[] = $monthlyOrders;
        }
        
        return [
            'months' => $months,
            'revenues' => $revenues,
            'order_counts' => $orderCounts,
        ];
    }
    
    private function getPersonalSalesTrendData()
    {
        $months = [];
        $revenues = [];
        $orderCounts = [];
        
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $monthlyRevenue = Order::where('user_id', Auth::id())
                ->where('order_status', 'completed')
                ->whereMonth('order_date', $date->month)
                ->whereYear('order_date', $date->year)
                ->sum('total_amount');
                
            $monthlyOrders = Order::where('user_id', Auth::id())
                ->whereMonth('order_date', $date->month)
                ->whereYear('order_date', $date->year)
                ->count();
                
            $revenues[] = (float) $monthlyRevenue;
            $orderCounts[] = $monthlyOrders;
        }
        
        return [
            'months' => $months,
            'revenues' => $revenues,
            'order_counts' => $orderCounts,
        ];
    }
}
