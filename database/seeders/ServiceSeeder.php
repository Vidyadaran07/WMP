<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\ServiceSubCategory;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        // Find or get a subcategory (assuming one exists)
        $subcategory = ServiceSubCategory::first();
        
        if ($subcategory) {
            // Update existing service if any
            $existingService = Service::first();
            if ($existingService) {
                $existingService->update([
                    'slug' => Str::slug($existingService->name),
                    'service_sub_category_id' => $subcategory->id,
                ]);
                $this->command->info("Updated existing service: {$existingService->name}");
            } else {
                // Create new service
                Service::create([
                    'name' => 'Premium Website Design',
                    'slug' => 'premium-website-design',
                    'description' => 'Our premium website design service includes custom UI/UX design, responsive layouts, modern animations, and comprehensive brand integration.',
                    'service_category_id' => $subcategory->service_category_id,
                    'service_sub_category_id' => $subcategory->id,
                    'status' => 'active',
                ]);
                $this->command->info("Created new service: Premium Website Design");
            }
        } else {
            $this->command->warn("No subcategory found. Please create a subcategory first.");
        }
    }
}