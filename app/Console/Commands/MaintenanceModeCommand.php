<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class MaintenanceModeCommand extends Command
{
    protected $signature = 'app:maintenance {mode : on/off} 
                            {--message= : Custom maintenance message}
                            {--retry=30 : Retry after seconds}
                            {--allow= : IP addresses to allow (comma separated)}';
    
    protected $description = 'Custom maintenance mode with enhanced features';
    
    public function handle()
    {
        $mode = $this->argument('mode');
        
        if ($mode === 'on') {
            $this->enableMaintenanceMode();
        } elseif ($mode === 'off') {
            $this->disableMaintenanceMode();
        } else {
            $this->error('Invalid mode. Use "on" or "off"');
            return 1;
        }
        
        return 0;
    }
    
    protected function enableMaintenanceMode()
    {
        $message = $this->option('message') ?? 'Scheduled maintenance in progress. We\'ll be back shortly!';
        $retry = $this->option('retry');
        $allow = $this->option('allow');
        
        // Build command
        $command = "down --retry={$retry} --message=\"{$message}\"";
        
        if ($allow) {
            $ips = explode(',', $allow);
            foreach ($ips as $ip) {
                $command .= " --allow=" . trim($ip);
            }
        }
        
        Artisan::call($command);
        
        // Store additional data in cache
        Cache::put('maintenance_data', [
            'enabled_at' => Carbon::now(),
            'message' => $message,
            'retry_after' => $retry,
            'allowed_ips' => $allow ? explode(',', $allow) : [],
            'expected_resolution' => Carbon::now()->addMinutes($retry)->diffForHumans()
        ], 3600);
        
        $this->info('✅ Maintenance mode enabled');
        $this->info("Message: {$message}");
        $this->info("Retry after: {$retry} seconds");
        
        if ($allow) {
            $this->info("Allowed IPs: {$allow}");
        }
    }
    
    protected function disableMaintenanceMode()
    {
        Artisan::call('up');
        Cache::forget('maintenance_data');
        
        $this->info('✅ Maintenance mode disabled');
        $this->info('Application is now live!');
    }
}