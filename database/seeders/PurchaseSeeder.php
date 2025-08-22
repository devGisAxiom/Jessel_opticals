<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Purchase;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\User;
use Carbon\Carbon;

class PurchaseSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $vendors = Vendor::all();
        $users = User::where('role_id', 1)->get(); // Admin users

        // Create purchases for the last 6 months
        for ($i = 0; $i < 50; $i++) {
            $product = $products->random();
            $vendor = $vendors->random();
            $user = $users->random();
            
            // Random date within last 6 months
            $orderDate = Carbon::now()->subDays(rand(1, 180));
            
            // Calculate realistic purchase price (60-80% of selling price)
            $buyingPrice = $product->selling_price * (rand(60, 80) / 100);
            $quantity = rand(10, 50);
            $totalAmount = $buyingPrice * $quantity;
            
            // Random status
            $statuses = ['pending', 'received'];
            $status = $statuses[array_rand($statuses)];
            
            Purchase::create([
                'product_id' => $product->id,
                'vendor_id' => $vendor->id,
                'user_id' => $user->id,
                'quantity' => $quantity,
                'buying_price' => $buyingPrice,
                'total_amount' => $totalAmount,
                'order_date' => $orderDate,
                'status' => $status,
                'notes' => 'Bulk purchase for inventory restocking',
            ]);
        }

        echo "Purchases seeded successfully!\n";
    }
}
