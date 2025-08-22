<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $salespeople = User::where('role_id', 2)->get(); // Salesperson users

        // Create orders for the last 12 months
        for ($i = 0; $i < 50; $i++) {
            $salesperson = $salespeople->random();
            
            // Random date within last 12 months
            $orderDate = Carbon::now()->subDays(rand(1, 365));
            
            // Random number of products in order (1-4 products)
            $numProducts = rand(1, 4);
            $selectedProducts = $products->random($numProducts);
            
            // Calculate totals
            $subtotal = 0;
            $items = [];
            
            foreach ($selectedProducts as $product) {
                $quantity = rand(1, $product->selling_price > 3000 ? 2 : 3);
                $itemTotal = $product->selling_price * $quantity;
                $subtotal += $itemTotal;
                
                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'unit_price' => $product->selling_price,
                    'total_amount' => $itemTotal
                ];
            }
            
            // Random discount (0-15%)
            $discount = rand(0, 15) / 100 * $subtotal;
            $totalAmount = $subtotal - $discount;
            
            // Random order status
            $orderStatuses = ['completed', 'pending'];
            $orderStatus = $orderStatuses[array_rand($orderStatuses)];
            
            // Random payment status
            $paymentStatuses = ['paid', 'pending', 'partial'];
            $paymentStatus = $paymentStatuses[array_rand($paymentStatuses)];
            
            // Create order
            $order = Order::create([
                'user_id' => $salesperson->id,
                'customer_name' => $this->getRandomIndianName(),
                'customer_email' => $this->getRandomEmail(),
                'customer_phone' => '+91-' . rand(7000000000, 9999999999),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'order_date' => $orderDate,
                'payment_status' => $paymentStatus,
                'order_status' => $orderStatus,
                'notes' => $this->getRandomOrderNote(),
            ]);
            
            // Create order items
            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_amount' => $item['total_amount'],
                ]);
            }
            
            // Update product stock if order is completed
            if ($orderStatus === 'completed') {
                foreach ($items as $item) {
                    $product = Product::find($item['product_id']);
                    $product->decrement('current_stock', $item['quantity']);
                }
            }
        }

        echo "Orders with multiple products seeded successfully!\n";
    }

    private function getRandomIndianName()
    {
        $firstNames = [
            'Rajesh', 'Priya', 'Amit', 'Neha', 'Vikram', 'Anjali', 'Rahul', 'Pooja',
            'Suresh', 'Kavita', 'Mohan', 'Sunita', 'Arun', 'Meera', 'Sanjay', 'Ritu',
            'Deepak', 'Anita', 'Ramesh', 'Sonia', 'Vijay', 'Priyanka', 'Ajay', 'Divya',
            'Kumar', 'Shweta', 'Rajiv', 'Nisha', 'Prakash', 'Rekha', 'Srinivas', 'Lakshmi'
        ];
        
        $lastNames = [
            'Kumar', 'Sharma', 'Patel', 'Singh', 'Malhotra', 'Desai', 'Verma', 'Gupta',
            'Joshi', 'Reddy', 'Iyer', 'Nair', 'Chopra', 'Kapoor', 'Tiwari', 'Yadav',
            'Mishra', 'Pandey', 'Chauhan', 'Saxena', 'Mehta', 'Shah', 'Bhatt', 'Rao'
        ];
        
        return $firstNames[array_rand($firstNames)] . ' ' . $lastNames[array_rand($lastNames)];
    }

    private function getRandomEmail()
    {
        $domains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'rediffmail.com'];
        $name = strtolower(str_replace(' ', '.', $this->getRandomIndianName()));
        return $name . '@' . $domains[array_rand($domains)];
    }

    private function getRandomOrderNote()
    {
        $notes = [
            'Customer requested home delivery',
            'Gift wrapped as requested',
            'Customer preferred specific color',
            'Rush order for special occasion',
            'Customer asked for prescription lenses',
            'Bulk order for office staff',
            'Customer requested premium packaging',
            'Special discount applied for regular customer',
            'Customer preferred specific brand',
            'Order placed during sale period',
            'Customer requested express delivery',
            'Bulk purchase for family members',
            'Customer asked for anti-glare coating',
            'Special order for wedding ceremony',
            'Customer preferred lightweight frames',
            'Multiple products for family members',
            'Corporate order with bulk discount',
            'Customer requested multiple styles',
            'Order includes accessories',
            'Special occasion order with multiple items'
        ];
        
        return $notes[array_rand($notes)];
    }
}
