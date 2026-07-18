<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class CleanOldBackups extends Command
{
    protected $signature = 'backup:clean {--days=30 : Number of days to keep backups}';
    protected $description = 'Delete old backup files';

    public function handle(BackupService $backupService)
    {
        $days = (int) $this->option('days');
        
        $this->info("Cleaning backups older than {$days} days...");
        
        $result = $backupService->cleanOldBackups($days);

        if ($result['success']) {
            $this->info($result['message']);
            return 0;
        }

        $this->error($result['message']);
        return 1;
    }
}
