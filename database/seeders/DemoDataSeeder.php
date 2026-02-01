<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Project;
use App\Models\ProjectTask;
use App\Models\ProjectFile;
use App\Models\Quotation;
use App\Models\Bill;
use App\Models\Lead;
use App\Models\SupportTicket;
use App\Models\Message;
use App\Models\Notification;
use App\Models\EmailTemplate;
use App\Models\WhatsAppTemplate;
use App\Models\DripCampaign;
use App\Models\DripCampaignEmail;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create demo users
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@wmp.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
            'phone' => '+919876543210',
        ]);

        $staff = User::create([
            'name' => 'Staff Member',
            'email' => 'staff@wmp.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'status' => 'active',
            'phone' => '+919876543211',
        ]);

        // Create test client account
        $testClient = User::create([
            'name' => 'Test Client',
            'email' => 'client@wmp.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'status' => 'active',
            'phone' => '+919876543212',
            'company' => 'Test Company Ltd',
            'email_verified_at' => now(),
        ]);

        // Create demo clients
        $clients = User::factory()->count(10)->create(['role' => 'user']);
        
        // Add test client to the clients collection
        $clients = $clients->push($testClient);

        // Create demo projects with tasks and files
        foreach ($clients->take(5) as $client) {
            $project = Project::factory()->create(['user_id' => $client->id]);
            
            // Add tasks
            ProjectTask::factory()->count(5)->create([
                'project_id' => $project->id,
            ]);

            // Add files
            ProjectFile::factory()->count(3)->create([
                'project_id' => $project->id,
            ]);
        }

        // Create demo quotations
        foreach ($clients->take(5) as $client) {
            Quotation::factory()->count(3)->create([
                'user_id' => $client->id,
                'status' => fake()->randomElement(['draft', 'sent', 'accepted', 'rejected']),
            ]);
        }

        // Create demo bills
        foreach ($clients->take(5) as $client) {
            Bill::factory()->count(2)->create([
                'user_id' => $client->id,
                'status' => fake()->randomElement(['pending', 'paid', 'cancelled']),
            ]);
        }

        // Create demo leads
        Lead::factory()->count(15)->create(['created_by' => $admin->id]);

        // Create demo support tickets
        foreach ($clients->take(5) as $client) {
            SupportTicket::factory()->count(2)->create(['user_id' => $client->id]);
        }

        // Create demo messages
        foreach ($clients->take(3) as $client) {
            Message::factory()->count(5)->create([
                'sender_id' => $staff->id,
                'recipient_id' => $client->id,
            ]);
        }

        // Create demo notifications
        foreach ($clients->take(5) as $client) {
            Notification::factory()->count(5)->create(['user_id' => $client->id]);
        }

        // Create demo email templates
        $this->createEmailTemplates();

        // Create demo WhatsApp templates
        $this->createWhatsAppTemplates();

        // Create demo drip campaign
        $this->createDripCampaign();

        // Create demo subscribers
        Subscriber::factory()->count(20)->create();

        $this->command->info('Demo data seeded successfully!');
        $this->command->info('Admin Login: admin@wmp.com / password');
        $this->command->info('Staff Login: staff@wmp.com / password');
        $this->command->info('Test Client Login: client@wmp.com / password');
        $this->command->info('Other Client Logins: Use any client email / password');
    }

    private function createEmailTemplates(): void
    {
        EmailTemplate::create([
            'name' => 'Quotation Email Template',
            'subject' => 'Quotation from {{company_name}} - {{quotation_number}}',
            'body' => '<h2>Hello {{user_name}},</h2><p>We are pleased to send you quotation #{{quotation_number}}.</p><p><strong>Amount:</strong> ₹{{amount}}</p><p><strong>Valid Until:</strong> {{valid_until}}</p><p>Thank you for your business!</p>',
            'type' => 'quotation',
            'variables' => ['user_name', 'company_name', 'quotation_number', 'amount', 'valid_until'],
            'is_active' => true,
        ]);

        EmailTemplate::create([
            'name' => 'Bill Notification Template',
            'subject' => 'New Bill #{{bill_number}} from {{company_name}}',
            'body' => '<h2>Hello {{user_name}},</h2><p>A new bill has been generated for you.</p><p><strong>Bill Number:</strong> {{bill_number}}</p><p><strong>Amount:</strong> ₹{{amount}}</p><p><strong>Due Date:</strong> {{due_date}}</p>',
            'type' => 'bill',
            'variables' => ['user_name', 'company_name', 'bill_number', 'amount', 'due_date'],
            'is_active' => true,
        ]);

        EmailTemplate::create([
            'name' => 'Payment Confirmation Template',
            'subject' => 'Payment Confirmed - Transaction #{{transaction_id}}',
            'body' => '<h2>Payment Confirmed!</h2><p>Hello {{user_name}},</p><p>Your payment has been successfully processed.</p><p><strong>Transaction ID:</strong> {{transaction_id}}</p><p><strong>Amount:</strong> ₹{{amount}}</p><p>Thank you!</p>',
            'type' => 'payment',
            'variables' => ['user_name', 'transaction_id', 'amount', 'bill_number'],
            'is_active' => true,
        ]);
    }

    private function createWhatsAppTemplates(): void
    {
        WhatsAppTemplate::create([
            'name' => 'Quotation Notification',
            'template_name' => 'quotation_notification',
            'message' => 'Hello {{user_name}}! A new quotation #{{quotation_number}} has been sent to you. Amount: ₹{{amount}}. View: {{link}}',
            'type' => 'quotation',
            'variables' => ['user_name', 'quotation_number', 'amount', 'link'],
            'is_active' => true,
        ]);

        WhatsAppTemplate::create([
            'name' => 'Payment Confirmation',
            'template_name' => 'payment_confirmation',
            'message' => 'Payment Confirmed! Transaction: {{transaction_id}}, Amount: ₹{{amount}}, Bill: #{{bill_number}}. Thank you!',
            'type' => 'payment',
            'variables' => ['transaction_id', 'amount', 'bill_number'],
            'is_active' => true,
        ]);

        WhatsAppTemplate::create([
            'name' => 'Lead Welcome',
            'template_name' => 'lead_welcome',
            'message' => 'Hello {{user_name}}! Thank you for contacting {{company_name}} regarding {{service_name}}. Our team will get back to you soon!',
            'type' => 'lead',
            'variables' => ['user_name', 'company_name', 'service_name'],
            'is_active' => true,
        ]);
    }

    private function createDripCampaign(): void
    {
        $campaign = DripCampaign::create([
            'name' => 'Welcome Campaign for New Leads',
            'description' => 'Automated welcome sequence for new leads',
            'trigger_type' => 'lead_created',
            'channel' => 'both',
            'delay_minutes' => 0,
            'is_active' => true,
        ]);

        DripCampaignEmail::create([
            'drip_campaign_id' => $campaign->id,
            'subject' => 'Welcome to WMP Creative Agency!',
            'body' => 'Hello! Thank you for your interest. We are excited to work with you.',
            'delay_minutes' => 0,
            'order' => 1,
            'is_active' => true,
        ]);

        DripCampaignEmail::create([
            'drip_campaign_id' => $campaign->id,
            'subject' => 'Our Services Overview',
            'body' => 'Here is an overview of our services and how we can help you achieve your goals.',
            'delay_minutes' => 1440, // 24 hours
            'order' => 2,
            'is_active' => true,
        ]);
    }
}
