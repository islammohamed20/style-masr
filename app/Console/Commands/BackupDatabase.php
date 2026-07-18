<?php

namespace App\Console\Commands;

use App\Services\BackupService;
use Illuminate\Console\Command;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database {--type=full : Type of backup (database, files, full)}';
    protected $description = 'Create a backup of the database and/or files';

    public function handle(BackupService $backupService)
    {
        $type = $this->option('type');
        
        $this->info("Creating {$type} backup...");
        
        switch ($type) {
            case 'database':
                $result = $backupService->createDatabaseBackup();
                break;
            case 'files':
                $result = $backupService->createFilesBackup();
                break;
            case 'full':
                $result = $backupService->createFullBackup();
                break;
            default:
                $this->error('Invalid backup type. Use: database, files, or full');
                return 1;
        }

        if ($result['success']) {
            $this->info($result['message']);
            $this->info("Filename: {$result['filename']}");
            $this->info("Size: {$result['size']}");
            return 0;
        }

        $this->error($result['message']);
        return 1;
    }
}
