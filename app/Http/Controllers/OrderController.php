<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['items.product', 'user']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%")
                  ->orWhere('order_number', 'like', "%{$search}%")
                  ->orWhereHas('items.product', function($productQuery) use ($search) {
                      $productQuery->where('name', 'like', "%{$search}%")
                                  ->orWhere('model_number', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->where('order_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('order_date', '<=', $request->date_to . ' 23:59:59');
        }

        // Note: Removed salesperson restriction - all users can see all orders

        $orders = $query->latest('order_date')->paginate(15);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        return view('orders.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'order_status' => 'required|in:pending,completed,cancelled',
            'payment_status' => 'required|in:pending,paid,partial',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Check stock availability for all items
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            if ($product->current_stock < $item['quantity']) {
                return back()->withErrors(['items' => "Insufficient stock for {$product->name}. Available: {$product->current_stock}"]);
            }
        }

        // Calculate totals
        $subtotal = 0;
        foreach ($request->items as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }
        
        $discount = $request->discount ?? 0;
        $totalAmount = $subtotal - $discount;

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'order_date' => now(),
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total_amount' => $totalAmount,
            'payment_status' => $request->payment_status,
            'order_status' => $request->order_status,
            'notes' => $request->notes
        ]);

        // Create order items
        foreach ($request->items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total_amount' => $item['quantity'] * $item['unit_price']
            ]);

            // Update product stock if status is completed
            if ($request->order_status === 'completed') {
                $product = Product::find($item['product_id']);
                $product->decrement('current_stock', $item['quantity']);
            }
        }

        return redirect()->route('orders.index')->with('success', 'Order created successfully.');
    }

    public function show(Order $order)
    {
        $order->load(['items.product', 'user']);
        return view('orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        // Note: Removed salesperson restriction - all users can edit all orders
        $order->load(['items.product']);
        return view('orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        // Note: Removed salesperson restriction - all users can edit all orders

        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'discount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
            'order_status' => 'required|in:pending,completed,cancelled',
            'payment_status' => 'required|in:pending,paid,partial',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Store old status for stock adjustment
        $oldStatus = $order->order_status;
        $newStatus = $request->order_status;

        // Calculate new totals
        $subtotal = 0;
        foreach ($request->items as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }
        
        $discount = $request->discount ?? 0;
        $totalAmount = $subtotal - $discount;

        // Update order details
        $order->update([
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total_amount' => $totalAmount,
            'payment_status' => $request->payment_status,
            'order_status' => $request->order_status,
            'notes' => $request->notes
        ]);

        // Handle stock adjustments and update order items
        $this->updateOrderItems($order, $request->items, $oldStatus, $newStatus);

        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    private function updateOrderItems($order, $newItems, $oldStatus, $newStatus)
    {
        $existingItems = $order->items->keyBy('id');
        $updatedItems = [];
        $deletedItems = [];

        foreach ($newItems as $itemData) {
            if (isset($itemData['item_id']) && $existingItems->has($itemData['item_id'])) {
                // Update existing item
                $item = $existingItems->get($itemData['item_id']);
                $oldQuantity = $item->quantity;
                $newQuantity = $itemData['quantity'];
                
                // Handle stock adjustment
                $this->adjustStockForItem($item->product_id, $oldQuantity, $newQuantity, $oldStatus, $newStatus);
                
                $item->update([
                    'product_id' => $itemData['product_id'],
                    'quantity' => $newQuantity,
                    'unit_price' => $itemData['unit_price'],
                    'total_amount' => $newQuantity * $itemData['unit_price']
                ]);
                
                $updatedItems[] = $item->id;
            } else {
                // Create new item
                $this->adjustStockForItem($itemData['product_id'], 0, $itemData['quantity'], $oldStatus, $newStatus);
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $itemData['product_id'],
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $itemData['unit_price'],
                    'total_amount' => $itemData['quantity'] * $itemData['unit_price']
                ]);
            }
        }

        // Delete items that are no longer in the order
        foreach ($existingItems as $item) {
            if (!in_array($item->id, $updatedItems)) {
                $this->adjustStockForItem($item->product_id, $item->quantity, 0, $oldStatus, $newStatus);
                $item->delete();
            }
        }
    }

    private function adjustStockForItem($productId, $oldQuantity, $newQuantity, $oldStatus, $newStatus)
    {
        $product = Product::find($productId);
        
        // If order was completed and is being changed
        if ($oldStatus === 'completed') {
            // Add back the old quantity
            $product->increment('current_stock', $oldQuantity);
        }
        
        // If new status is completed, remove the new quantity
        if ($newStatus === 'completed') {
            // Check if enough stock is available
            if ($product->current_stock < $newQuantity) {
                throw new \Exception("Insufficient stock for product {$product->name}. Available: {$product->current_stock}");
            }
            $product->decrement('current_stock', $newQuantity);
        }
    }

    public function destroy(Order $order)
    {
        // Note: Removed salesperson restriction - all users can delete all orders

        // Add stock back if order was completed
        if ($order->order_status === 'completed') {
            foreach ($order->items as $item) {
                $item->product->increment('current_stock', $item->quantity);
            }
        }

        $order->delete();

        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }
}
