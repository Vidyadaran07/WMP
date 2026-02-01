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
        // Add indexes to frequently queried columns (with error handling for duplicates)
        
        // Helper function to safely add index
        $safeAddIndex = function ($table, $columns) {
            try {
                Schema::table($table, function (Blueprint $table) use ($columns) {
                    if (is_array($columns)) {
                        $table->index($columns);
                    } else {
                        $table->index($columns);
                    }
                });
            } catch (\Illuminate\Database\QueryException $e) {
                // Index already exists, skip
                if (strpos($e->getMessage(), 'Duplicate key') === false) {
                    throw $e;
                }
            }
        };
        
        // Leads table indexes
        if (Schema::hasTable('leads')) {
            $safeAddIndex('leads', 'status');
            $safeAddIndex('leads', 'source');
            $safeAddIndex('leads', 'created_at');
            $safeAddIndex('leads', ['status', 'created_at']);
        }

        // Projects table indexes
        if (Schema::hasTable('projects')) {
            $safeAddIndex('projects', 'user_id');
            $safeAddIndex('projects', 'status');
            $safeAddIndex('projects', ['user_id', 'status']);
        }

        // Quotations table indexes
        if (Schema::hasTable('quotations')) {
            $safeAddIndex('quotations', 'user_id');
            $safeAddIndex('quotations', 'status');
            $safeAddIndex('quotations', 'quotation_number');
        }

        // Bills table indexes
        if (Schema::hasTable('bills')) {
            $safeAddIndex('bills', 'user_id');
            $safeAddIndex('bills', 'status');
            $safeAddIndex('bills', 'bill_number');
        }

        // Support tickets indexes
        if (Schema::hasTable('support_tickets')) {
            $safeAddIndex('support_tickets', 'user_id');
            $safeAddIndex('support_tickets', 'status');
        }

        // Services and Products indexes
        if (Schema::hasTable('services')) {
            $safeAddIndex('services', 'status');
        }

        if (Schema::hasTable('products')) {
            $safeAddIndex('products', 'status');
        }

        // Drip campaigns indexes
        if (Schema::hasTable('drip_campaigns')) {
            $safeAddIndex('drip_campaigns', ['trigger_type', 'is_active']);
        }

        // System settings indexes
        if (Schema::hasTable('system_settings') && Schema::hasColumn('system_settings', 'key')) {
            try {
                Schema::table('system_settings', function (Blueprint $table) {
                    $table->unique('key');
                });
            } catch (\Illuminate\Database\QueryException $e) {
                // Unique constraint already exists
            }
            
            try {
                Schema::table('system_settings', function (Blueprint $table) {
                    $table->index('key');
                });
            } catch (\Illuminate\Database\QueryException $e) {
                // Index already exists
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['source']);
            $table->dropIndex(['created_at']);
            $table->dropIndex(['status', 'created_at']);
        });

        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['user_id', 'status']);
        });

        Schema::table('quotations', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['quotation_number']);
        });

        Schema::table('bills', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            $table->dropIndex(['bill_number']);
        });

        Schema::table('support_tickets', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
            $table->dropIndex(['status']);
            // Only drop assigned_to index if it exists
            if (Schema::hasColumn('support_tickets', 'assigned_to')) {
                $table->dropIndex(['assigned_to']);
            }
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['status']);
        });

        Schema::table('drip_campaigns', function (Blueprint $table) {
            $table->dropIndex(['trigger_type', 'is_active']);
        });

        Schema::table('system_settings', function (Blueprint $table) {
            $table->dropUnique(['key']);
            $table->dropIndex(['key']);
        });
    }
};

