<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard Report - {{ now()->format('Y-m-d') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            font-size: 20px;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 10px;
            color: #666;
        }
        .section {
            margin-bottom: 25px;
            page-break-inside: avoid;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 5px;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }
        .kpi-box {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }
        .kpi-label {
            font-size: 10px;
            color: #666;
            margin-bottom: 5px;
        }
        .kpi-value {
            font-size: 16px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        table th,
        table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .two-column {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        @media print {
            .section {
                page-break-inside: avoid;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Dashboard Report</h1>
        <p>WMP Creative Agency</p>
        <p>Generated: {{ now()->format('F d, Y \a\t g:i A') }}</p>
        <p>Date Range: {{ $dateRange }}</p>
    </div>

    <!-- KPI Metrics -->
    <div class="section">
        <div class="section-title">Key Performance Indicators</div>
        <div class="kpi-grid">
            <div class="kpi-box">
                <div class="kpi-label">Total Leads</div>
                <div class="kpi-value">{{ number_format($stats['total_leads'] ?? 0) }}</div>
            </div>
            <div class="kpi-box">
                <div class="kpi-label">Active Projects</div>
                <div class="kpi-value">{{ number_format($stats['active_projects'] ?? 0) }}</div>
            </div>
            <div class="kpi-box">
                <div class="kpi-label">Open Tickets</div>
                <div class="kpi-value">{{ number_format($stats['open_tickets'] ?? 0) }}</div>
            </div>
            <div class="kpi-box">
                <div class="kpi-label">Revenue (This Month)</div>
                <div class="kpi-value">₹{{ number_format($stats['revenue_month'] ?? 0, 2) }}</div>
            </div>
            <div class="kpi-box">
                <div class="kpi-label">Pending Quotations</div>
                <div class="kpi-value">{{ number_format($stats['pending_quotations'] ?? 0) }}</div>
            </div>
            <div class="kpi-box">
                <div class="kpi-label">Active Staff</div>
                <div class="kpi-value">{{ number_format($stats['active_staff'] ?? 0) }}</div>
            </div>
        </div>
    </div>

    <!-- Revenue Trend -->
    <div class="section">
        <div class="section-title">Revenue Trend (Last 12 Months)</div>
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Revenue (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($revenueTrend['labels'] ?? [] as $index => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td>₹{{ number_format($revenueTrend['data'][$index] ?? 0, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Top Clients -->
    <div class="section">
        <div class="section-title">Top Clients by Revenue</div>
        <table>
            <thead>
                <tr>
                    <th>Client Name</th>
                    <th>Revenue (₹)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topClientsByRevenue['labels'] ?? [] as $index => $client)
                <tr>
                    <td>{{ $client }}</td>
                    <td>₹{{ number_format($topClientsByRevenue['data'][$index] ?? 0, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Conversion Funnel -->
    <div class="section">
        <div class="section-title">Conversion Funnel</div>
        <table>
            <thead>
                <tr>
                    <th>Stage</th>
                    <th>Count</th>
                    <th>Conversion Rate</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Leads</td>
                    <td>{{ $conversionFunnel['data'][0] ?? 0 }}</td>
                    <td>100%</td>
                </tr>
                <tr>
                    <td>Quotations</td>
                    <td>{{ $conversionFunnel['data'][1] ?? 0 }}</td>
                    <td>{{ $conversionFunnel['conversionRates']['lead_to_quote'] ?? 0 }}%</td>
                </tr>
                <tr>
                    <td>Bills</td>
                    <td>{{ $conversionFunnel['data'][2] ?? 0 }}</td>
                    <td>{{ $conversionFunnel['conversionRates']['quote_to_bill'] ?? 0 }}%</td>
                </tr>
                <tr>
                    <td>Paid</td>
                    <td>{{ $conversionFunnel['data'][3] ?? 0 }}</td>
                    <td>{{ $conversionFunnel['conversionRates']['bill_to_paid'] ?? 0 }}%</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Quotation Status -->
    <div class="section">
        <div class="section-title">Quotations by Status</div>
        <div class="two-column">
            <table>
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($quotesByStatus ?? [] as $status => $count)
                    <tr>
                        <td>{{ ucfirst($status) }}</td>
                        <td>{{ $count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <table>
                <thead>
                    <tr>
                        <th>Project Status</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($projectStatusDistribution['labels'] ?? [] as $index => $status)
                    <tr>
                        <td>{{ $status }}</td>
                        <td>{{ $projectStatusDistribution['data'][$index] ?? 0 }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Lead Source Breakdown -->
    <div class="section">
        <div class="section-title">Lead Source Breakdown</div>
        <table>
            <thead>
                <tr>
                    <th>Source</th>
                    <th>Count</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $totalLeads = array_sum($leadSourceBreakdown['data'] ?? []);
                @endphp
                @foreach($leadSourceBreakdown['labels'] ?? [] as $index => $source)
                    @if(($leadSourceBreakdown['data'][$index] ?? 0) > 0)
                    <tr>
                        <td>{{ $source }}</td>
                        <td>{{ $leadSourceBreakdown['data'][$index] }}</td>
                        <td>{{ $totalLeads > 0 ? number_format(($leadSourceBreakdown['data'][$index] / $totalLeads) * 100, 2) : 0 }}%</td>
                    </tr>
                    @endif
                @endforeach
            </tbody>
        </table>
    </div>

    <div style="margin-top: 30px; padding-top: 10px; border-top: 1px solid #ddd; text-align: center; font-size: 10px; color: #666;">
        <p>This report was generated automatically by WMP Creative Agency Dashboard System</p>
        <p>For questions or concerns, please contact the system administrator</p>
    </div>
</body>
</html>

