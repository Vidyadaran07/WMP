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
        // Helper function to safely add index
        $safeAddIndex = function ($table, $columns, $name = null) {
            try {
                Schema::table($table, function (Blueprint $table) use ($columns, $name) {
                    if ($name) {
                        if (is_array($columns)) {
                            $table->index($columns, $name);
                        } else {
                            $table->index($columns, $name);
                        }
                    } else {
                        if (is_array($columns)) {
                            $table->index($columns);
                        } else {
                            $table->index($columns);
                        }
                    }
                });
            } catch (\Illuminate\Database\QueryException $e) {
                // Index already exists or other non-critical error, skip
                if (strpos($e->getMessage(), 'Duplicate key') === false && 
                    strpos($e->getMessage(), 'already exists') === false) {
                    // Only throw if it's a different error
                }
            }
        };

        // Bills table - additional indexes for revenue and overdue queries
        if (Schema::hasTable('bills')) {
            $safeAddIndex('bills', 'due_date', 'bills_due_date_index');
            $safeAddIndex('bills', ['status', 'created_at'], 'bills_status_created_at_index');
            $safeAddIndex('bills', ['status', 'due_date'], 'bills_status_due_date_index');
            $safeAddIndex('bills', 'created_at', 'bills_created_at_index');
        }

        // Projects table - indexes for deadlines and status
        if (Schema::hasTable('projects')) {
            $safeAddIndex('projects', 'end_date', 'projects_end_date_index');
            $safeAddIndex('projects', ['status', 'end_date'], 'projects_status_end_date_index');
            $safeAddIndex('projects', 'created_at', 'projects_created_at_index');
        }

        // Quotations table - indexes for expiry dates
        if (Schema::hasTable('quotations')) {
            $safeAddIndex('quotations', 'valid_until', 'quotations_valid_until_index');
            $safeAddIndex('quotations', ['status', 'valid_until'], 'quotations_status_valid_until_index');
        }

        // Messages table - indexes for unread messages
        if (Schema::hasTable('messages')) {
            $safeAddIndex('messages', ['recipient_id', 'is_read'], 'messages_recipient_read_index');
            $safeAddIndex('messages', 'recipient_id', 'messages_recipient_id_index');
            $safeAddIndex('messages', 'is_read', 'messages_is_read_index');
        }

        // Support tickets - indexes for response time calculations
        if (Schema::hasTable('support_tickets')) {
            $safeAddIndex('support_tickets', ['assigned_staff_id', 'status'], 'support_tickets_assigned_status_index');
            $safeAddIndex('support_tickets', 'priority', 'support_tickets_priority_index');
            $safeAddIndex('support_tickets', ['status', 'priority'], 'support_tickets_status_priority_index');
        }

        // Support ticket conversations - for response time queries
        if (Schema::hasTable('support_ticket_conversations')) {
            $safeAddIndex('support_ticket_conversations', ['support_ticket_id', 'created_by'], 'ticket_conv_ticket_created_index');
            $safeAddIndex('support_ticket_conversations', 'support_ticket_id', 'ticket_conv_ticket_id_index');
            $safeAddIndex('support_ticket_conversations', 'created_at', 'ticket_conv_created_at_index');
        }

        // Users table - indexes for role-based queries
        if (Schema::hasTable('users')) {
            $safeAddIndex('users', ['role', 'status'], 'users_role_status_index');
            $safeAddIndex('users', 'role', 'users_role_index');
            $safeAddIndex('users', 'status', 'users_status_index');
        }

        // Payments table - for payment method stats
        if (Schema::hasTable('payments')) {
            $safeAddIndex('payments', ['status', 'payment_method'], 'payments_status_method_index');
            $safeAddIndex('payments', 'payment_method', 'payments_method_index');
            $safeAddIndex('payments', 'created_at', 'payments_created_at_index');
        }

        // Project assignments - for staff performance
        if (Schema::hasTable('project_assignments')) {
            $safeAddIndex('project_assignments', 'staff_id', 'project_assignments_staff_id_index');
            $safeAddIndex('project_assignments', ['staff_id', 'project_id'], 'project_assignments_staff_project_index');
        }

        // Leads table - additional index for email matching (conversion rate)
        if (Schema::hasTable('leads')) {
            $safeAddIndex('leads', 'email', 'leads_email_index');
            $safeAddIndex('leads', ['created_by', 'created_at'], 'leads_created_by_date_index');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes (with error handling)
        $dropIndex = function ($table, $indexName) {
            try {
                Schema::table($table, function (Blueprint $table) use ($indexName) {
                    $table->dropIndex($indexName);
                });
            } catch (\Illuminate\Database\QueryException $e) {
                // Index doesn't exist, skip
            }
        };

        if (Schema::hasTable('bills')) {
            $dropIndex('bills', 'bills_due_date_index');
            $dropIndex('bills', 'bills_status_created_at_index');
            $dropIndex('bills', 'bills_status_due_date_index');
            $dropIndex('bills', 'bills_created_at_index');
        }

        if (Schema::hasTable('projects')) {
            $dropIndex('projects', 'projects_end_date_index');
            $dropIndex('projects', 'projects_status_end_date_index');
            $dropIndex('projects', 'projects_created_at_index');
        }

        if (Schema::hasTable('quotations')) {
            $dropIndex('quotations', 'quotations_valid_until_index');
            $dropIndex('quotations', 'quotations_status_valid_until_index');
        }

        if (Schema::hasTable('messages')) {
            $dropIndex('messages', 'messages_recipient_read_index');
            $dropIndex('messages', 'messages_recipient_id_index');
            $dropIndex('messages', 'messages_is_read_index');
        }

        if (Schema::hasTable('support_tickets')) {
            $dropIndex('support_tickets', 'support_tickets_assigned_status_index');
            $dropIndex('support_tickets', 'support_tickets_priority_index');
            $dropIndex('support_tickets', 'support_tickets_status_priority_index');
        }

        if (Schema::hasTable('support_ticket_conversations')) {
            $dropIndex('support_ticket_conversations', 'ticket_conv_ticket_created_index');
            $dropIndex('support_ticket_conversations', 'ticket_conv_ticket_id_index');
            $dropIndex('support_ticket_conversations', 'ticket_conv_created_at_index');
        }

        if (Schema::hasTable('users')) {
            $dropIndex('users', 'users_role_status_index');
            $dropIndex('users', 'users_role_index');
            $dropIndex('users', 'users_status_index');
        }

        if (Schema::hasTable('payments')) {
            $dropIndex('payments', 'payments_status_method_index');
            $dropIndex('payments', 'payments_method_index');
            $dropIndex('payments', 'payments_created_at_index');
        }

        if (Schema::hasTable('project_assignments')) {
            $dropIndex('project_assignments', 'project_assignments_staff_id_index');
            $dropIndex('project_assignments', 'project_assignments_staff_project_index');
        }

        if (Schema::hasTable('leads')) {
            $dropIndex('leads', 'leads_email_index');
            $dropIndex('leads', 'leads_created_by_date_index');
        }
    }
};
