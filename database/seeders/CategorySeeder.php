<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create main categories
        $mainCategories = [
            ['name' => 'Eyeglasses', 'status' => 'active'],
            ['name' => 'Contact Lenses', 'status' => 'active'],
            ['name' => 'Sunglasses', 'status' => 'active'],
            ['name' => 'Accessories', 'status' => 'active'],
        ];

        foreach ($mainCategories as $categoryData) {
            Category::create($categoryData);
        }

        // Create subcategories
        $eyeglasses = Category::where('name', 'Eyeglasses')->first();
        $sunglasses = Category::where('name', 'Sunglasses')->first();
        $accessories = Category::where('name', 'Accessories')->first();

        if ($eyeglasses) {
            Category::create([
                'name' => 'Reading Glasses',
                'parent_id' => $eyeglasses->id,
                'status' => 'active'
            ]);
            Category::create([
                'name' => 'Computer Glasses',
                'parent_id' => $eyeglasses->id,
                'status' => 'active'
            ]);
            Category::create([
                'name' => 'Progressive Lenses',
                'parent_id' => $eyeglasses->id,
                'status' => 'active'
            ]);
        }

        if ($sunglasses) {
            Category::create([
                'name' => 'Polarized Sunglasses',
                'parent_id' => $sunglasses->id,
                'status' => 'active'
            ]);
            Category::create([
                'name' => 'UV Protection Sunglasses',
                'parent_id' => $sunglasses->id,
                'status' => 'active'
            ]);
        }

        if ($accessories) {
            Category::create([
                'name' => 'Cases',
                'parent_id' => $accessories->id,
                'status' => 'active'
            ]);
            Category::create([
                'name' => 'Cleaning Supplies',
                'parent_id' => $accessories->id,
                'status' => 'active'
            ]);
        }

        $this->command->info('Categories seeded successfully!');
    }
}
