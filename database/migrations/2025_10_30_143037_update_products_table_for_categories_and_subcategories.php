<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop old category column
            $table->dropColumn('category');
            
            // Add foreign key to product_categories
            $table->foreignId('product_category_id')->nullable()->constrained('product_categories')->onDelete('set null')->after('description');
            
            // Add foreign key to product_sub_categories
            $table->foreignId('product_sub_category_id')->nullable()->constrained('product_sub_categories')->onDelete('set null')->after('product_category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Drop foreign keys
            $table->dropForeign(['product_category_id']);
            $table->dropColumn('product_category_id');
            
            $table->dropForeign(['product_sub_category_id']);
            $table->dropColumn('product_sub_category_id');
            
            // Restore old column
            $table->string('category')->nullable()->after('description');
        });
    }
};
