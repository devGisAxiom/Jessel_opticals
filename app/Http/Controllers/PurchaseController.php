<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Product;
use App\Models\Vendor;
use App\Models\Category;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    public function index(Request $request)
    {
        $query = Purchase::with(['product', 'vendor', 'user']);

        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('product', function($productQuery) use ($search) {
                    $productQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('model_number', 'like', "%{$search}%");
                })
                ->orWhereHas('vendor', function($vendorQuery) use ($search) {
                    $vendorQuery->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        // Filter by vendor
        if ($request->has('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }

        // Filter by date range
        if ($request->has('date_from')) {
            $query->where('purchase_date', '>=', $request->date_from);
        }

        if ($request->has('date_to')) {
            $query->where('purchase_date', '<=', $request->date_to);
        }

        $purchases = $query->latest('purchase_date')->paginate(15);
        $vendors = Vendor::where('status', 'active')->get();

        return view('purchases.index', compact('purchases', 'vendors'));
    }

    public function create()
    {
        $products = Product::where('status', 'active')->get();
        $vendors = Vendor::where('status', 'active')->get();
        $categories = Category::where('status', 'active')->get();
        return view('purchases.create', compact('products', 'vendors', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'vendor_id' => 'required|exists:vendors,id',
            'purchase_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'buying_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,received'
        ]);

        $totalAmount = $request->quantity * $request->buying_price;

        $purchase = Purchase::create([
            'product_id' => $request->product_id,
            'vendor_id' => $request->vendor_id,
            'user_id' => auth()->id(),
            'purchase_date' => $request->purchase_date,
            'quantity' => $request->quantity,
            'buying_price' => $request->buying_price,
            'selling_price' => $request->selling_price,
            'total_amount' => $totalAmount,
            'notes' => $request->notes,
            'status' => $request->status
        ]);

        // Update product stock and selling price if status is received
        if ($request->status === 'received') {
            $product = Product::find($request->product_id);
            $product->increment('current_stock', $request->quantity);
            $product->update(['selling_price' => $request->selling_price]);
        }

        return redirect()->route('purchases.index')->with('success', 'Purchase created successfully.');
    }

    public function show(Purchase $purchase)
    {
        $purchase->load(['product', 'vendor', 'user']);
        return view('purchases.show', compact('purchase'));
    }

    public function edit(Purchase $purchase)
    {
        $products = Product::where('status', 'active')->get();
        $vendors = Vendor::where('status', 'active')->get();
        return view('purchases.edit', compact('purchase', 'products', 'vendors'));
    }

    public function update(Request $request, Purchase $purchase)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'vendor_id' => 'required|exists:vendors,id',
            'purchase_date' => 'required|date',
            'quantity' => 'required|integer|min:1',
            'buying_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'required|in:pending,received'
        ]);

        $totalAmount = $request->quantity * $request->buying_price;

        // Handle stock adjustment based on status change
        $oldStatus = $purchase->status;
        $newStatus = $request->status;
        $oldQuantity = $purchase->quantity;
        $newQuantity = $request->quantity;

        // If status changed from pending to received, add stock and update selling price
        if ($oldStatus === 'pending' && $newStatus === 'received') {
            $purchase->product->increment('current_stock', $newQuantity);
            $purchase->product->update(['selling_price' => $request->selling_price]);
        }
        // If status changed from received to pending, remove stock
        elseif ($oldStatus === 'received' && $newStatus === 'pending') {
            $purchase->product->decrement('current_stock', $oldQuantity);
        }
        // If status remained received but quantity or selling price changed
        elseif ($oldStatus === 'received' && $newStatus === 'received') {
            $quantityDifference = $newQuantity - $oldQuantity;
            if ($quantityDifference > 0) {
                $purchase->product->increment('current_stock', $quantityDifference);
            } elseif ($quantityDifference < 0) {
                $purchase->product->decrement('current_stock', abs($quantityDifference));
            }
            // Update selling price if it changed
            if ($purchase->selling_price != $request->selling_price) {
                $purchase->product->update(['selling_price' => $request->selling_price]);
            }
        }

        $purchase->update([
            'product_id' => $request->product_id,
            'vendor_id' => $request->vendor_id,
            'purchase_date' => $request->purchase_date,
            'quantity' => $request->quantity,
            'buying_price' => $request->buying_price,
            'selling_price' => $request->selling_price,
            'total_amount' => $totalAmount,
            'notes' => $request->notes,
            'status' => $request->status
        ]);

        return redirect()->route('purchases.index')->with('success', 'Purchase updated successfully.');
    }

    public function markAsReceived(Purchase $purchase)
    {
        if ($purchase->status === 'pending') {
            $purchase->product->increment('current_stock', $purchase->quantity);
            $purchase->product->update(['selling_price' => $purchase->selling_price]);
            $purchase->update(['status' => 'received']);
            
            return response()->json([
                'success' => true,
                'message' => 'Purchase marked as received. Product stock increased by ' . $purchase->quantity . ' units and selling price updated.'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Purchase is already marked as received.'
        ]);
    }

    public function markAsPending(Purchase $purchase)
    {
        if ($purchase->status === 'received') {
            $purchase->product->decrement('current_stock', $purchase->quantity);
            $purchase->update(['status' => 'pending']);
            
            return response()->json([
                'success' => true,
                'message' => 'Purchase marked as pending. Product stock decreased by ' . $purchase->quantity . ' units.'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Purchase is already marked as pending.'
        ]);
    }

    public function getRecentPurchases(Product $product)
    {
        $recentPurchases = $product->purchases()
            ->with(['vendor', 'product.primaryImage'])
            ->orderBy('purchase_date', 'desc')
            ->take(2)
            ->get();

        // Load the primary image with the product
        $product->load('primaryImage');

        return response()->json([
            'success' => true,
            'product' => [
                'name' => $product->name,
                'model_number' => $product->model_number,
                'primary_image' => $product->primaryImage ? [
                    'image_url' => $product->primaryImage->image_url,
                    'image_path' => $product->primaryImage->image_path
                ] : null
            ],
            'purchases' => $recentPurchases
        ]);
    }

    public function destroy(Purchase $purchase)
    {
        // Remove stock if purchase was received
        if ($purchase->status === 'received') {
            $purchase->product->decrement('current_stock', $purchase->quantity);
        }

        $purchase->delete();

        return redirect()->route('purchases.index')->with('success', 'Purchase deleted successfully.');
    }
}
