<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\WaNotificationService;

class SendSystemAlarms extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sys:alarm';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Consolidated system alarms for stock expiry, debt due dates, and bot status';

    /**
     * Execute the console command.
     */
    public function handle(WaNotificationService $waService)
    {
        $this->info('Checking system status and generating alerts...');
        
        $success = $waService->sendSummaryAlertToAdmin();

        if ($success) {
            $this->info('System alarms sent successfully.');
        } else {
            $this->info('No alerts to send or failed to send.');
        }
    }
}
