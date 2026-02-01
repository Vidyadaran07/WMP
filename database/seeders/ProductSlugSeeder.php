<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSlugSeeder extends Seeder
{
    public function run(): void
    {
        // Update all products to have slugs
        $products = Product::whereNull('slug')->get();
        
        foreach ($products as $product) {
            $product->slug = Str::slug($product->name);
            $product->save();
            $this->command->info("Updated product: {$product->name} with slug: {$product->slug}");
        }
        
        if ($products->count() === 0) {
            $this->command->info("All products already have slugs.");
        }
    }
}