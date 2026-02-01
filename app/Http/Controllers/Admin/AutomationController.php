<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AutomationController extends Controller
{
    public function index(Request $request)
    {
        $filters = [
            'status' => $request->input('status', 'active'),
            'channel' => $request->input('channel', 'all'),
        ];

        $kpis = [
            ['title' => 'Active Automations', 'value' => 12, 'change' => '+2 this week'],
            ['title' => 'Contacts in Flow', 'value' => '5,240', 'change' => '+480 new'],
            ['title' => 'Avg Completion', 'value' => '68%', 'change' => '+4% vs last month'],
            ['title' => 'Paused Flows', 'value' => 3, 'change' => 'Review required'],
        ];

        $workflows = [
            [
                'name' => 'Lead Nurture Drip',
                'channel' => ['Email', 'SMS'],
                'status' => 'active',
                'steps' => 6,
                'contacts' => 1800,
                'updated_at' => now()->subHours(3),
            ],
            [
                'name' => 'Onboarding Checklist',
                'channel' => ['Email'],
                'status' => 'active',
                'steps' => 5,
                'contacts' => 940,
                'updated_at' => now()->subDay(),
            ],
            [
                'name' => 'Invoice Reminder Loop',
                'channel' => ['SMS'],
                'status' => 'paused',
                'steps' => 4,
                'contacts' => 320,
                'updated_at' => now()->subDays(2),
            ],
            [
                'name' => 'Churn Winback Sequence',
                'channel' => ['Email', 'WhatsApp'],
                'status' => 'draft',
                'steps' => 7,
                'contacts' => 0,
                'updated_at' => now()->subDays(4),
            ],
        ];

        $activity = [
            ['time' => 'Today 10:30 AM', 'title' => 'Lead Nurture Drip step updated', 'detail' => 'Added “request demo” email follow-up.'],
            ['time' => 'Yesterday 04:15 PM', 'title' => 'Invoice Reminder Loop paused', 'detail' => 'Paused due to poor SMS delivery after testing.'],
            ['time' => '3 days ago', 'title' => 'New draft created: Churn Winback Sequence', 'detail' => 'Pending approval from marketing lead.'],
        ];

        return view('admin.automations.index', [
            'filters' => $filters,
            'kpis' => $kpis,
            'workflows' => $workflows,
            'activity' => $activity,
        ]);
    }
}


