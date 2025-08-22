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
        // Update existing orders to have the new fields
        DB::table('orders')->whereNull('order_number')->update([
            'order_number' => DB::raw("CONCAT('ORD-', YEAR(created_at), '-', LPAD(id, 6, '0'))"),
            'payment_status' => 'pending',
            'order_status' => DB::raw('COALESCE(status, "pending")'),
            'subtotal' => DB::raw('COALESCE(total_amount, 0)'),
            'discount' => 0,
        ]);

        // Create order items for existing orders that don't have them
        $orders = DB::table('orders')->whereNull('order_number')->get();
        
        foreach ($orders as $order) {
            // Check if this order already has order items
            $existingItems = DB::table('order_items')->where('order_id', $order->id)->count();
            
            if ($existingItems == 0) {
                // Create order item from the old single product structure
                DB::table('order_items')->insert([
                    'order_id' => $order->id,
                    'product_id' => $order->product_id ?? 1, // Default to first product if null
                    'quantity' => $order->quantity ?? 1,
                    'unit_price' => $order->unit_price ?? 0,
                    'total_amount' => $order->total_amount ?? 0,
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // This migration is not reversible as it's a data migration
    }
};
