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
        Schema::table('services', function (Blueprint $table) {
            // Drop old category column
            $table->dropColumn('category');
            
            // Drop old tags JSON column
            $table->dropColumn('tags');
            
            // Add foreign key to service_categories
            $table->foreignId('service_category_id')->nullable()->constrained('service_categories')->onDelete('set null')->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // Drop foreign key
            $table->dropForeign(['service_category_id']);
            $table->dropColumn('service_category_id');
            
            // Restore old columns
            $table->string('category')->nullable()->after('description');
            $table->json('tags')->nullable()->after('category');
        });
    }
};
