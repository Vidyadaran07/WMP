<?php

namespace App\Console\Commands;

use App\Services\DripCampaignService;
use Illuminate\Console\Command;

class ProcessDripCampaigns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'campaigns:process';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process pending drip campaign emails';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $service = new DripCampaignService();
        $service->processPendingEmails();
        
        $this->info('Drip campaigns processed successfully.');
    }
}

