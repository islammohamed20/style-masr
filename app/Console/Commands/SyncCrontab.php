<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\CronJob;

class SyncCrontab extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:sync-crontab';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync crontab jobs from server to database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Reading crontab...');

        try {
            // Read crontab for current user
            $crontab = shell_exec('crontab -l 2>/dev/null');

            if (empty($crontab)) {
                $this->warn('No crontab found for current user.');
                return;
            }

            $lines = explode("\n", $crontab);
            $imported = 0;
            $skipped = 0;

            foreach ($lines as $line) {
                $line = trim($line);

                // Skip empty lines and comments
                if (empty($line) || str_starts_with($line, '#')) {
                    continue;
                }

                // Parse cron line
                $parsed = $this->parseCronLine($line);

                if ($parsed) {
                    // Check if already exists
                    $exists = CronJob::where('schedule', $parsed['schedule'])
                        ->where('command', $parsed['command'])
                        ->exists();

                    if (!$exists) {
                        CronJob::create([
                            'name' => $parsed['name'],
                            'command' => $parsed['command'],
                            'schedule' => $parsed['schedule'],
                            'execute_cycle' => $parsed['execute_cycle'],
                            'description' => 'Imported from crontab',
                            'is_active' => true,
                        ]);

                        $imported++;
                        $this->info("Imported: {$parsed['name']}");
                    } else {
                        $skipped++;
                    }
                }
            }

            $this->info("Sync completed. Imported: {$imported}, Skipped: {$skipped}");

        } catch (\Exception $e) {
            $this->error("Error syncing crontab: " . $e->getMessage());
        }
    }

    private function parseCronLine($line)
    {
        // Cron format: * * * * * command
        $parts = preg_split('/\s+/', $line, 6);

        if (count($parts) < 6) {
            return null;
        }

        $schedule = implode(' ', array_slice($parts, 0, 5));
        $command = $parts[5];

        // Determine execute cycle
        $executeCycle = $this->determineExecuteCycle($schedule);

        // Generate a name from command
        $name = $this->generateName($command);

        return [
            'schedule' => $schedule,
            'command' => $command,
            'execute_cycle' => $executeCycle,
            'name' => $name,
        ];
    }

    private function determineExecuteCycle($schedule)
    {
        // Simple detection based on schedule pattern
        if (str_contains($schedule, '* * * * *')) {
            return 'custom';
        }

        if (preg_match('/^\d+\s+\d+\s+\*\s+\*\s+\*$/', $schedule)) {
            return 'daily';
        }

        if (preg_match('/^\d+\s+\d+\s+\*\s+\*\s+\d+$/', $schedule)) {
            return 'weekly';
        }

        if (preg_match('/^\d+\s+\d+\s+\d+\s+\*\s+\*$/', $schedule)) {
            return 'monthly';
        }

        return 'custom';
    }

    private function generateName($command)
    {
        // Extract meaningful part from command
        $command = preg_replace('/^cd [^&]+&&\s*/', '', $command);
        $command = preg_replace('/>>.*$/', '', $command);
        $command = trim($command);

        // Get first 50 chars
        $name = substr($command, 0, 50);

        // If it's an artisan command, use the command name
        if (str_contains($name, 'php artisan')) {
            preg_match('/php artisan ([\w:-]+)/', $name, $matches);
            if (isset($matches[1])) {
                return 'Artisan: ' . $matches[1];
            }
        }

        return $name;
    }
}
