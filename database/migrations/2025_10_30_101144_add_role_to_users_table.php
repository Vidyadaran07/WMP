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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'staff', 'user'])->default('user')->after('email');
            $table->string('phone')->nullable()->after('password');
            $table->string('profile_image')->nullable()->after('phone');
            $table->string('company')->nullable()->after('profile_image');
            $table->text('address')->nullable()->after('company');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('address');
            $table->timestamp('last_login')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'profile_image', 'company', 'address', 'status', 'last_login']);
        });
    }
};
