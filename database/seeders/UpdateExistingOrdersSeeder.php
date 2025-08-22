<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class UpdateExistingOrdersSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $orders = Order::with('items')->get();
        
        echo "Updating existing orders to have multiple products...\n";
        
        foreach ($orders as $order) {
            $currentItems = $order->items;
            $currentItemCount = $currentItems->count();
            
            // Skip if order already has multiple items
            if ($currentItemCount > 1) {
                continue;
            }
            
            // Add 1-3 additional products to each order
            $additionalProducts = rand(1, 3);
            $availableProducts = $products->whereNotIn('id', $currentItems->pluck('product_id'));
            
            if ($availableProducts->count() < $additionalProducts) {
                $additionalProducts = $availableProducts->count();
            }
            
            if ($additionalProducts > 0) {
                $selectedProducts = $availableProducts->random($additionalProducts);
                
                foreach ($selectedProducts as $product) {
                    $quantity = rand(1, $product->selling_price > 3000 ? 2 : 3);
                    $itemTotal = $product->selling_price * $quantity;
                    
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $quantity,
                        'unit_price' => $product->selling_price,
                        'total_amount' => $itemTotal,
                    ]);
                }
                
                // Recalculate order totals
                $this->recalculateOrderTotals($order);
                
                echo "Updated Order #{$order->order_number}: Added {$additionalProducts} products\n";
            }
        }
        
        echo "Existing orders updated successfully!\n";
    }
    
    private function recalculateOrderTotals($order)
    {
        $order->load('items');
        
        $subtotal = $order->items->sum('total_amount');
        $discount = $order->discount ?? 0;
        $totalAmount = $subtotal - $discount;
        
        $order->update([
            'subtotal' => $subtotal,
            'total_amount' => $totalAmount,
        ]);
    }
}
