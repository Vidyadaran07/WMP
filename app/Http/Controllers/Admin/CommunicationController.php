<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CommunicationController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'channel' => $request->input('channel', 'all'),
            'status' => $request->input('status', 'all'),
            'date_range' => $request->input('date_range', '7d'),
        ];

        $kpis = [
            [
                'title' => 'Email Delivered',
                'value' => '24,580',
                'change' => '+8.4%',
                'subtitle' => 'Last 7 days',
                'icon' => 'mail',
            ],
            [
                'title' => 'SMS Delivered',
                'value' => '8,140',
                'change' => '+3.1%',
                'subtitle' => 'Last 7 days',
                'icon' => 'sms',
            ],
            [
                'title' => 'Open Rate',
                'value' => '42.5%',
                'change' => '+2.3%',
                'subtitle' => 'vs previous period',
                'icon' => 'open',
            ],
            [
                'title' => 'Click Rate',
                'value' => '9.8%',
                'change' => '+0.9%',
                'subtitle' => 'vs previous period',
                'icon' => 'click',
            ],
        ];

        $campaigns = [
            [
                'name' => 'Welcome Series',
                'channel' => 'Email',
                'audience' => 'New Leads',
                'sent' => 4500,
                'open_rate' => '58%',
                'click_rate' => '12%',
                'status' => 'active',
                'schedule' => 'Ongoing automation',
            ],
            [
                'name' => 'Invoice Reminder',
                'channel' => 'SMS',
                'audience' => 'Billing Clients',
                'sent' => 1200,
                'open_rate' => 'N/A',
                'click_rate' => '4%',
                'status' => 'scheduled',
                'schedule' => 'Daily 6 PM',
            ],
            [
                'name' => 'Product Launch Teaser',
                'channel' => 'Email',
                'audience' => 'All Contacts',
                'sent' => 9800,
                'open_rate' => '44%',
                'click_rate' => '11%',
                'status' => 'completed',
                'schedule' => 'Completed 3 days ago',
            ],
            [
                'name' => 'Support Satisfaction Check-in',
                'channel' => 'SMS',
                'audience' => 'Closed Tickets',
                'sent' => 600,
                'open_rate' => 'N/A',
                'click_rate' => '6%',
                'status' => 'active',
                'schedule' => 'Triggered',
            ],
        ];

        $activity = [
            [
                'time' => 'Today • 09:20 AM',
                'title' => 'Email campaign “Product Launch Teaser” completed',
                'detail' => 'Delivered to 9,800 recipients with 44% open rate.',
            ],
            [
                'time' => 'Yesterday • 06:00 PM',
                'title' => 'Daily SMS reminders sent',
                'detail' => '1,200 billing reminders delivered, 15 replies received.',
            ],
            [
                'time' => '2 days ago',
                'title' => 'New automation draft saved',
                'detail' => '“Lead Nurture Drip” waiting for approval.',
            ],
        ];

        return view('admin.communications.index', [
            'filters' => $filters,
            'kpis' => $kpis,
            'campaigns' => $campaigns,
            'activity' => $activity,
        ]);
    }

    public function create()
    {
        return view('admin.communications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'channel' => ['required', 'in:email,sms'],
            'audience' => ['required', 'string', 'max:150'],
            'schedule_type' => ['required', 'in:immediate,specific,automation'],
            'scheduled_at' => ['nullable', 'date'],
            'subject' => ['nullable', 'string', 'max:180'],
            'sms_message' => ['nullable', 'string', 'max:300'],
            'email_preview' => ['nullable', 'string', 'max:300'],
        ]);

        // Placeholder: Persist campaign when messaging providers are integrated.

        return redirect()
            ->route('admin.communications.index')
            ->with('status', 'Campaign "' . $validated['name'] . '" drafted in sandbox mode.');
    }
}


