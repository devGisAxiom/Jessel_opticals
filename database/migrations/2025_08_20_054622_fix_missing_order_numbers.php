<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Get all orders that don't have order numbers
        $orders = DB::table('orders')->whereNull('order_number')->orWhere('order_number', '')->get();
        
        foreach ($orders as $order) {
            // Generate order number based on year and ID
            $year = date('Y', strtotime($order->created_at));
            $orderNumber = 'ORD-' . $year . '-' . str_pad($order->id, 6, '0', STR_PAD_LEFT);
            
            DB::table('orders')
                ->where('id', $order->id)
                ->update(['order_number' => $orderNumber]);
        }
        
        // Also ensure all orders have the required fields
        DB::table('orders')->whereNull('payment_status')->update(['payment_status' => 'pending']);
        DB::table('orders')->whereNull('order_status')->update(['order_status' => 'pending']);
        DB::table('orders')->whereNull('subtotal')->update(['subtotal' => DB::raw('total_amount')]);
        DB::table('orders')->whereNull('discount')->update(['discount' => 0]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is not reversible as it's a data fix
    }
};
