<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // Get categories
        $eyeglassesCategory = Category::where('name', 'Eyeglasses')->first();
        $sunglassesCategory = Category::where('name', 'Sunglasses')->first();
        $contactLensesCategory = Category::where('name', 'Contact Lenses')->first();
        $accessoriesCategory = Category::where('name', 'Accessories')->first();

        $products = [
            // Eyeglasses
            [
                'category_id' => $eyeglassesCategory->id,
                'model_number' => 'EG-001',
                'name' => 'Classic Round Eyeglasses',
                'selling_price' => 2500.00,
                'specifications' => 'Round frame, Metal construction, Size: 54mm, Bridge: 18mm, Temple: 140mm',
                'current_stock' => 45,
                'low_stock_threshold' => 10,
                'status' => 'active',
            ],
            [
                'category_id' => $eyeglassesCategory->id,
                'model_number' => 'EG-002',
                'name' => 'Modern Square Eyeglasses',
                'selling_price' => 3200.00,
                'specifications' => 'Square frame, Acetate construction, Size: 56mm, Bridge: 20mm, Temple: 145mm',
                'current_stock' => 38,
                'low_stock_threshold' => 8,
                'status' => 'active',
            ],
            [
                'category_id' => $eyeglassesCategory->id,
                'model_number' => 'EG-003',
                'name' => 'Premium Rectangular Frames',
                'selling_price' => 4500.00,
                'specifications' => 'Rectangular frame, Titanium construction, Size: 58mm, Bridge: 22mm, Temple: 150mm',
                'current_stock' => 25,
                'low_stock_threshold' => 5,
                'status' => 'active',
            ],
            [
                'category_id' => $eyeglassesCategory->id,
                'model_number' => 'EG-004',
                'name' => 'Vintage Cat Eye Glasses',
                'selling_price' => 3800.00,
                'specifications' => 'Cat eye frame, Acetate construction, Size: 52mm, Bridge: 18mm, Temple: 140mm',
                'current_stock' => 32,
                'low_stock_threshold' => 7,
                'status' => 'active',
            ],
            [
                'category_id' => $eyeglassesCategory->id,
                'model_number' => 'EG-005',
                'name' => 'Lightweight Rimless Frames',
                'selling_price' => 5200.00,
                'specifications' => 'Rimless design, Titanium construction, Size: 60mm, Bridge: 20mm, Temple: 145mm',
                'current_stock' => 18,
                'low_stock_threshold' => 4,
                'status' => 'active',
            ],

            // Sunglasses
            [
                'category_id' => $sunglassesCategory->id,
                'model_number' => 'SG-001',
                'name' => 'Aviator Sunglasses',
                'selling_price' => 2800.00,
                'specifications' => 'Classic aviator design, Metal frame, UV400 protection, Size: 58mm',
                'current_stock' => 42,
                'low_stock_threshold' => 10,
                'status' => 'active',
            ],
            [
                'category_id' => $sunglassesCategory->id,
                'model_number' => 'SG-002',
                'name' => 'Wayfarer Sunglasses',
                'selling_price' => 2200.00,
                'specifications' => 'Timeless wayfarer style, Acetate frame, UV400 protection, Size: 56mm',
                'current_stock' => 55,
                'low_stock_threshold' => 12,
                'status' => 'active',
            ],
            [
                'category_id' => $sunglassesCategory->id,
                'model_number' => 'SG-003',
                'name' => 'Polarized Sports Sunglasses',
                'selling_price' => 3500.00,
                'specifications' => 'Sports design, Polarized lenses, UV400 protection, Size: 62mm',
                'current_stock' => 28,
                'low_stock_threshold' => 6,
                'status' => 'active',
            ],
            [
                'category_id' => $sunglassesCategory->id,
                'model_number' => 'SG-004',
                'name' => 'Designer Round Sunglasses',
                'selling_price' => 4200.00,
                'specifications' => 'Round frame, Premium materials, UV400 protection, Size: 54mm',
                'current_stock' => 35,
                'low_stock_threshold' => 8,
                'status' => 'active',
            ],

            // Contact Lenses
            [
                'category_id' => $contactLensesCategory->id,
                'model_number' => 'CL-001',
                'name' => 'Daily Disposable Contact Lenses',
                'selling_price' => 1200.00,
                'specifications' => '30 lenses per box, 14.2mm diameter, 8.6mm base curve, -1.00 to -6.00 power',
                'current_stock' => 120,
                'low_stock_threshold' => 20,
                'status' => 'active',
            ],
            [
                'category_id' => $contactLensesCategory->id,
                'model_number' => 'CL-002',
                'name' => 'Monthly Contact Lenses',
                'selling_price' => 800.00,
                'specifications' => '6 lenses per box, 14.0mm diameter, 8.4mm base curve, -0.50 to -8.00 power',
                'current_stock' => 85,
                'low_stock_threshold' => 15,
                'status' => 'active',
            ],
            [
                'category_id' => $contactLensesCategory->id,
                'model_number' => 'CL-003',
                'name' => 'Colored Contact Lenses',
                'selling_price' => 1500.00,
                'specifications' => '10 lenses per box, Natural brown color, 14.2mm diameter, 8.6mm base curve',
                'current_stock' => 65,
                'low_stock_threshold' => 12,
                'status' => 'active',
            ],

            // Accessories
            [
                'category_id' => $accessoriesCategory->id,
                'model_number' => 'ACC-001',
                'name' => 'Premium Eyeglass Case',
                'selling_price' => 450.00,
                'specifications' => 'Hard case, Microfiber lining, Fits most frames, Black color',
                'current_stock' => 95,
                'low_stock_threshold' => 20,
                'status' => 'active',
            ],
            [
                'category_id' => $accessoriesCategory->id,
                'model_number' => 'ACC-002',
                'name' => 'Microfiber Cleaning Cloth',
                'selling_price' => 150.00,
                'specifications' => 'Premium microfiber, 15x15cm, Anti-scratch, Washable',
                'current_stock' => 200,
                'low_stock_threshold' => 40,
                'status' => 'active',
            ],
            [
                'category_id' => $accessoriesCategory->id,
                'model_number' => 'ACC-003',
                'name' => 'Eyeglass Repair Kit',
                'selling_price' => 300.00,
                'specifications' => 'Screwdriver, spare screws, nose pads, carrying case',
                'current_stock' => 75,
                'low_stock_threshold' => 15,
                'status' => 'active',
            ],
            [
                'category_id' => $accessoriesCategory->id,
                'model_number' => 'ACC-004',
                'name' => 'Contact Lens Solution',
                'selling_price' => 250.00,
                'specifications' => '120ml bottle, Multi-purpose solution, Suitable for all lens types',
                'current_stock' => 110,
                'low_stock_threshold' => 25,
                'status' => 'active',
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create($productData);
            
            // Create placeholder image for each product
            $this->createPlaceholderImage($product);
        }

        echo "Products seeded successfully!\n";
    }

    private function createPlaceholderImage($product)
    {
        // Create a simple placeholder image using GD
        $width = 400;
        $height = 300;
        $image = imagecreate($width, $height);
        
        // Set colors
        $bgColor = imagecolorallocate($image, 240, 240, 240); // Light grey background
        $textColor = imagecolorallocate($image, 100, 100, 100); // Dark grey text
        $accentColor = imagecolorallocate($image, 70, 130, 180); // Steel blue accent
        
        // Fill background
        imagefill($image, 0, 0, $bgColor);
        
        // Draw a simple frame/border
        imagerectangle($image, 10, 10, $width-10, $height-10, $accentColor);
        imagerectangle($image, 15, 15, $width-15, $height-15, $accentColor);
        
        // Add text
        $text = $product->name;
        $fontSize = 4;
        $textWidth = strlen($text) * imagefontwidth($fontSize);
        $textHeight = imagefontheight($fontSize);
        $x = ($width - $textWidth) / 2;
        $y = ($height - $textHeight) / 2;
        
        imagestring($image, $fontSize, $x, $y, $text, $textColor);
        
        // Add model number
        $modelText = $product->model_number;
        $modelX = ($width - strlen($modelText) * imagefontwidth(3)) / 2;
        $modelY = $y + $textHeight + 20;
        imagestring($image, 3, $modelX, $modelY, $modelText, $accentColor);
        
        // Save image
        $filename = 'product_' . $product->id . '.jpg';
        $path = 'products/' . $filename;
        
        // Ensure storage directory exists
        if (!Storage::disk('public')->exists('products')) {
            Storage::disk('public')->makeDirectory('products');
        }
        
        // Save image to storage
        ob_start();
        imagejpeg($image, null, 80);
        $imageData = ob_get_clean();
        Storage::disk('public')->put($path, $imageData);
        
        // Clean up
        imagedestroy($image);
        
        // Create product image record
        ProductImage::create([
            'product_id' => $product->id,
            'image_path' => $path,
            'is_primary' => true,
            'sort_order' => 0,
        ]);
    }
}
