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
            // Add slug column
            $table->string('slug')->nullable()->unique()->after('name');
            
            // Add foreign key to service_sub_categories
            $table->foreignId('service_sub_category_id')->nullable()->constrained('service_sub_categories')->onDelete('set null')->after('service_category_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropForeign(['service_sub_category_id']);
            $table->dropColumn(['slug', 'service_sub_category_id']);
        });
    }
};
