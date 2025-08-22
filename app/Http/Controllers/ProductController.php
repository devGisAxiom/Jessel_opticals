<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'primaryImage']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('model_number', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $products = $query->latest()->paginate(15);
        $categories = Category::where('parent_id', '!=', null)->get();

        return view('products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $parentCategories = Category::where('parent_id', null)->with('children')->get();
        $subcategories = collect(); // Will be populated via AJAX
        
        return view('products.create', compact('parentCategories', 'subcategories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'parent_category_id' => 'nullable|exists:categories,id',
            'model_number' => 'required|string|unique:products',
            'name' => 'required|string|max:255',
            'selling_price' => 'required|numeric|min:0',
            'buying_price' => 'nullable|numeric|min:0',
            'specifications' => 'nullable|string',
            'description' => 'nullable|string',
            'current_stock' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $product = Product::create($request->except(['images', 'parent_category_id']));

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => $index === 0, // First image is primary
                    'sort_order' => $index
                ]);
            }
        }

        // Handle AJAX request for quick add
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Product created successfully!',
                'product' => $product->load('category')
            ]);
        }

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'images', 'orderItems.order', 'purchases']);
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $parentCategories = Category::where('parent_id', null)->with('children')->get();
        
        // Load the product with its category and parent category
        $product->load(['images', 'category.parent']);
        
        // Get subcategories for the current product's parent category
        $subcategories = collect();
        if ($product->category && $product->category->parent_id) {
            $subcategories = Category::where('parent_id', $product->category->parent_id)->get();
        }
        
        return view('products.edit', compact('product', 'parentCategories', 'subcategories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'parent_category_id' => 'nullable|exists:categories,id',
            'model_number' => 'required|string|unique:products,model_number,' . $product->id,
            'name' => 'required|string|max:255',
            'selling_price' => 'required|numeric|min:0',
            'specifications' => 'nullable|string',
            'current_stock' => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:0',
            'status' => 'required|in:active,inactive',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'primary_image_id' => 'nullable|exists:product_images,id'
        ]);

        $product->update($request->except(['images', 'parent_category_id', 'primary_image_id']));

        // Handle primary image selection
        if ($request->has('primary_image_id')) {
            // Remove primary status from all images
            $product->images()->update(['is_primary' => false]);
            
            // Set the selected image as primary
            $product->images()->where('id', $request->primary_image_id)->update(['is_primary' => true]);
        }

        // Handle new image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                
                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                    'is_primary' => false,
                    'sort_order' => $product->images()->count() + $index
                ]);
            }
        }

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        // Delete associated images
        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image_path);
        }

        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }

    public function getSubcategories(Category $category)
    {
        $subcategories = $category->children()->where('status', 'active')->get();
        return response()->json($subcategories);
    }

    public function deleteImage(Product $product, ProductImage $image)
    {
        // Ensure the image belongs to the product
        if ($image->product_id !== $product->id) {
            return response()->json(['error' => 'Image not found'], 404);
        }

        // Don't allow deleting the last image
        if ($product->images()->count() <= 1) {
            return response()->json(['error' => 'Cannot delete the last image'], 400);
        }

        // If this is the primary image, make another image primary
        if ($image->is_primary) {
            $newPrimary = $product->images()->where('id', '!=', $image->id)->first();
            if ($newPrimary) {
                $newPrimary->update(['is_primary' => true]);
            }
        }

        // Delete the image file from storage
        Storage::disk('public')->delete($image->image_path);

        // Delete the image record
        $image->delete();

        return response()->json(['success' => true, 'message' => 'Image deleted successfully']);
    }

    public function uploadImage(Request $request, Product $product)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        try {
            $image = $request->file('image');
            $path = $image->store('products', 'public');
            
            $productImage = ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
                'is_primary' => $product->images()->count() === 0, // First image becomes primary
                'sort_order' => $product->images()->count()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Image uploaded successfully',
                'image' => [
                    'id' => $productImage->id,
                    'image_url' => $productImage->image_url,
                    'is_primary' => $productImage->is_primary,
                    'sort_order' => $productImage->sort_order
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function setPrimaryImage(Request $request, Product $product, ProductImage $image)
    {
        // Ensure the image belongs to the product
        if ($image->product_id !== $product->id) {
            return response()->json(['error' => 'Image not found'], 404);
        }

        try {
            // Remove primary from all other images
            $product->images()->update(['is_primary' => false]);
            
            // Set this image as primary
            $image->update(['is_primary' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Primary image updated successfully',
                'image_id' => $image->id
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update primary image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function reorderImage(Request $request, Product $product, ProductImage $image)
    {
        $request->validate([
            'new_position' => 'required|integer|min:0'
        ]);

        // Ensure the image belongs to the product
        if ($image->product_id !== $product->id) {
            return response()->json(['error' => 'Image not found'], 404);
        }

        try {
            $newPosition = $request->new_position;
            $currentPosition = $image->sort_order;
            $totalImages = $product->images()->count();

            // Ensure position is within bounds
            if ($newPosition < 0 || $newPosition >= $totalImages) {
                return response()->json(['error' => 'Invalid position'], 400);
            }

            if ($newPosition < $currentPosition) {
                // Moving up: increment sort_order for images between new and current position
                $product->images()
                    ->where('sort_order', '>=', $newPosition)
                    ->where('sort_order', '<', $currentPosition)
                    ->increment('sort_order');
            } else {
                // Moving down: decrement sort_order for images between current and new position
                $product->images()
                    ->where('sort_order', '>', $currentPosition)
                    ->where('sort_order', '<=', $newPosition)
                    ->decrement('sort_order');
            }

            // Update the moved image
            $image->update(['sort_order' => $newPosition]);

            return response()->json([
                'success' => true,
                'message' => 'Image reordered successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to reorder image: ' . $e->getMessage()
            ], 500);
        }
    }

    public function search(Request $request)
    {
        $query = $request->get('q', '');
        
        $products = Product::where('status', 'active')
            ->where('current_stock', '>', 0)
            ->where(function($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('model_number', 'like', "%{$query}%")
                  ->orWhere('specifications', 'like', "%{$query}%")
                  ->orWhereHas('category', function($categoryQuery) use ($query) {
                      $categoryQuery->where('name', 'like', "%{$query}%");
                  });
            })
            ->with(['category', 'primaryImage'])
            ->limit(10)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'model_number' => $product->model_number,
                    'selling_price' => $product->selling_price,
                    'current_stock' => $product->current_stock,
                    'category' => $product->category->name,
                    'image_url' => $product->primaryImage ? $product->primaryImage->image_url : null,
                    'text' => $product->name . ' (' . $product->model_number . ') - ' . $product->category->name . ' - Stock: ' . $product->current_stock . ' - ₹' . number_format($product->selling_price, 2)
                ];
            });

        return response()->json($products);
    }
}
