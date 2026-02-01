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
        Schema::table('service_categories', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('description');
            $table->string('image')->nullable()->after('icon');
            $table->string('meta_title')->nullable()->after('is_active');
            $table->string('meta_description', 160)->nullable()->after('meta_title');
        });

        Schema::table('service_tags', function (Blueprint $table) {
            $table->string('icon')->nullable()->after('description');
            $table->string('image')->nullable()->after('icon');
            $table->string('meta_title')->nullable()->after('is_active');
            $table->string('meta_description', 160)->nullable()->after('meta_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_categories', function (Blueprint $table) {
            $table->dropColumn(['icon', 'image', 'meta_title', 'meta_description']);
        });

        Schema::table('service_tags', function (Blueprint $table) {
            $table->dropColumn(['icon', 'image', 'meta_title', 'meta_description']);
        });
    }
};
