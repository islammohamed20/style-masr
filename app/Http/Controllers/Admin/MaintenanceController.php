<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\MaintenanceWindow;
use App\Services\BackupService;
use App\Models\CronJob;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class MaintenanceController extends Controller
{
    public function __construct(protected BackupService $backupService) {}

    public function index()
    {
        $backups    = $this->backupService->getBackups();
        $systemInfo = $this->backupService->getSystemInfo();
        $cronJobs   = CronJob::orderBy('created_at', 'desc')->get();

        $databaseSize = $this->getDatabaseSize();
        $storageSize  = $this->getStorageSize();

        // Full system details (merged from systemInfo page)
        $fullInfo = [
            'server' => [
                'os'              => PHP_OS,
                'php_version'     => PHP_VERSION,
                'laravel_version' => app()->version(),
                'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
                'document_root'   => $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown',
            ],
            'database' => [
                'type'    => config('database.default'),
                'version' => $this->getDatabaseVersion(),
                'size'    => $databaseSize,
            ],
            'storage' => [
                'disk_free'    => $this->formatBytes(disk_free_space(base_path())),
                'disk_total'   => $this->formatBytes(disk_total_space(base_path())),
                'disk_free_bytes'  => disk_free_space(base_path()),
                'disk_total_bytes' => disk_total_space(base_path()),
                'storage_size' => $storageSize,
            ],
            'php_config' => [
                'memory_limit'       => ini_get('memory_limit'),
                'max_execution_time' => ini_get('max_execution_time') . 's',
                'upload_max_filesize'=> ini_get('upload_max_filesize'),
                'post_max_size'      => ini_get('post_max_size'),
                'max_input_vars'     => ini_get('max_input_vars'),
            ],
            'extensions' => [
                'gd'       => extension_loaded('gd')       ? 'Installed' : 'Not Installed',
                'curl'     => extension_loaded('curl')     ? 'Installed' : 'Not Installed',
                'zip'      => extension_loaded('zip')      ? 'Installed' : 'Not Installed',
                'mbstring' => extension_loaded('mbstring') ? 'Installed' : 'Not Installed',
                'pdo'      => extension_loaded('pdo')      ? 'Installed' : 'Not Installed',
                'openssl'  => extension_loaded('openssl')  ? 'Installed' : 'Not Installed',
            ],
        ];

        $sshLogs = $this->getSshLogs(100);

        return view('admin.maintenance.index', compact(
            'backups', 'systemInfo', 'databaseSize', 'storageSize', 'fullInfo', 'cronJobs', 'sshLogs'
        ));
    }

    public function sshLogs(Request $request)
    {
        $logs = $this->getSshLogs(100);

        return response()->json([
            'logs' => $logs,
            'count' => count($logs),
        ]);
    }

    public function createBackup(Request $request)
    {
        $request->validate([
            'type' => 'required|in:database,files,full',
        ]);

        $type = $request->input('type');
        
        switch ($type) {
            case 'database':
                $result = $this->backupService->createDatabaseBackup();
                break;
            case 'files':
                $result = $this->backupService->createFilesBackup();
                break;
            case 'full':
                $result = $this->backupService->createFullBackup();
                break;
        }

        if ($result['success']) {
            return redirect()->route('control-style.maintenance.index')
                ->with('success', $result['message']);
        }

        return redirect()->route('control-style.maintenance.index')
            ->with('error', $result['message']);
    }

    public function deleteBackup(Request $request)
    {
        $request->validate([
            'filename' => 'required|string',
        ]);

        $filename = $request->input('filename');
        
        if ($this->backupService->deleteBackup($filename)) {
            return response()->json([
                'success' => true,
                'message' => 'تم حذف النسخة الاحتياطية بنجاح'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'فشل في حذف النسخة الاحتياطية'
        ], 400);
    }

    public function downloadBackup(string $filename)
    {
        $response = $this->backupService->downloadBackup($filename);
        
        if ($response) {
            return $response;
        }

        return redirect()->route('control-style.maintenance.index')
            ->with('error', 'الملف غير موجود');
    }

    public function restoreBackup(Request $request)
    {
        $request->validate([
            'filename' => 'required|string',
        ]);

        $filename = $request->input('filename');
        $result = $this->backupService->restoreDatabase($filename);

        if ($result['success']) {
            return redirect()->route('control-style.maintenance.index')
                ->with('success', $result['message']);
        }

        return redirect()->route('control-style.maintenance.index')
            ->with('error', $result['message']);
    }

    public function cleanOldBackups(Request $request)
    {
        $days = $request->input('days', 30);
        $result = $this->backupService->cleanOldBackups($days);

        if ($result['success']) {
            return redirect()->route('control-style.maintenance.index')
                ->with('success', $result['message']);
        }

        return redirect()->route('control-style.maintenance.index')
            ->with('error', $result['message']);
    }

    public function optimizeDatabase()
    {
        $result = $this->backupService->optimizeDatabase();

        if ($result['success']) {
            return redirect()->route('control-style.maintenance.index')
                ->with('success', $result['message']);
        }

        return redirect()->route('control-style.maintenance.index')
            ->with('error', $result['message']);
    }

    public function clearCache()
    {
        $result = $this->backupService->clearCache();

        if ($result['success']) {
            return redirect()->route('control-style.maintenance.index')
                ->with('success', $result['message']);
        }

        return redirect()->route('control-style.maintenance.index')
            ->with('error', $result['message']);
    }

    public function clearLogs()
    {
        try {
            $logPath = storage_path('logs');
            $files = File::files($logPath);
            $deleted = 0;

            foreach ($files as $file) {
                if ($file->getExtension() === 'log') {
                    File::delete($file->getPathname());
                    $deleted++;
                }
            }

            return redirect()->route('control-style.maintenance.index')
                ->with('success', "تم حذف {$deleted} ملف سجل");

        } catch (\Exception $e) {
            return redirect()->route('control-style.maintenance.index')
                ->with('error', 'خطأ في حذف ملفات السجلات: ' . $e->getMessage());
        }
    }

    public function cleanSessions()
    {
        try {
            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('last_activity', '<', now()->subHours(24)->timestamp)
                    ->delete();
                
                return redirect()->route('control-style.maintenance.index')
                    ->with('success', 'تم تنظيف الجلسات القديمة بنجاح');
            }

            if (config('session.driver') === 'file') {
                Artisan::call('session:gc');
                return redirect()->route('control-style.maintenance.index')
                    ->with('success', 'تم تنظيف الجلسات القديمة بنجاح');
            }

            return redirect()->route('control-style.maintenance.index')
                ->with('error', 'نوع تخزين الجلسات غير مدعوم');

        } catch (\Exception $e) {
            return redirect()->route('control-style.maintenance.index')
                ->with('error', 'خطأ في تنظيف الجلسات: ' . $e->getMessage());
        }
    }

    public function cleanTempFiles()
    {
        try {
            $tempPaths = [
                storage_path('framework/cache/data'),
                storage_path('framework/sessions'),
                storage_path('framework/views'),
            ];

            $deletedFiles = 0;
            $deletedSize = 0;

            foreach ($tempPaths as $path) {
                if (File::exists($path)) {
                    $files = File::allFiles($path);
                    foreach ($files as $file) {
                        $deletedSize += $file->getSize();
                        File::delete($file->getPathname());
                        $deletedFiles++;
                    }
                }
            }

            return redirect()->route('control-style.maintenance.index')
                ->with('success', "تم حذف {$deletedFiles} ملف مؤقت (" . $this->formatBytes($deletedSize) . ")");

        } catch (\Exception $e) {
            return redirect()->route('control-style.maintenance.index')
                ->with('error', 'خطأ في حذف الملفات المؤقتة: ' . $e->getMessage());
        }
    }

    public function systemInfo()
    {
        return redirect()->route('control-style.maintenance.index');
    }

    protected function getDatabaseVersion(): string
    {
        try {
            $dbConnection = config('database.default');
            
            if ($dbConnection === 'mysql') {
                $result = DB::select('SELECT VERSION() as version');
                return $result[0]->version ?? 'Unknown';
            } elseif ($dbConnection === 'sqlite') {
                $result = DB::select('SELECT sqlite_version() as version');
                return $result[0]->version ?? 'Unknown';
            }
            
            return 'Unknown';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    protected function getDatabaseSize(): string
    {
        try {
            $dbConnection = config('database.default');
            
            if ($dbConnection === 'sqlite') {
                $dbPath = config('database.connections.sqlite.database');
                if (File::exists($dbPath)) {
                    return $this->formatBytes(File::size($dbPath));
                }
            } elseif ($dbConnection === 'mysql') {
                $database = config('database.connections.mysql.database');
                $result = DB::select("
                    SELECT SUM(data_length + index_length) as size 
                    FROM information_schema.TABLES 
                    WHERE table_schema = ?
                ", [$database]);
                
                if (!empty($result) && isset($result[0]->size)) {
                    return $this->formatBytes($result[0]->size);
                }
            }
            
            return 'Unknown';
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    protected function getStorageSize(): string
    {
        try {
            $storagePath = storage_path('app/public');
            $size = 0;
            
            if (File::exists($storagePath)) {
                $files = File::allFiles($storagePath);
                foreach ($files as $file) {
                    $size += $file->getSize();
                }
            }
            
            return $this->formatBytes($size);
        } catch (\Exception $e) {
            return 'Unknown';
        }
    }

    protected function formatBytes($bytes, $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision) . ' ' . $units[$i];
    }

    // Cron Job Management
    public function storeCronJob(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'command' => 'required|string',
            'schedule' => 'required|string',
            'execute_cycle' => 'required|in:daily,weekly,monthly,custom',
            'description' => 'nullable|string',
        ]);

        $cronJob = CronJob::create([
            'name' => $request->name,
            'command' => $request->command,
            'schedule' => $request->schedule,
            'execute_cycle' => $request->execute_cycle,
            'description' => $request->description,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة المهمة المجدولة بنجاح',
            'cron_job' => $cronJob
        ]);
    }

    public function updateCronJob(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'command' => 'required|string',
            'schedule' => 'required|string',
            'execute_cycle' => 'required|in:daily,weekly,monthly,custom',
            'description' => 'nullable|string',
        ]);

        $cronJob = CronJob::findOrFail($id);
        $cronJob->update([
            'name' => $request->name,
            'command' => $request->command,
            'schedule' => $request->schedule,
            'execute_cycle' => $request->execute_cycle,
            'description' => $request->description,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث المهمة المجدولة بنجاح',
            'cron_job' => $cronJob
        ]);
    }

    public function deleteCronJob($id)
    {
        $cronJob = CronJob::findOrFail($id);
        $cronJob->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المهمة المجدولة بنجاح'
        ]);
    }

    public function toggleCronJob($id)
    {
        $cronJob = CronJob::findOrFail($id);
        $cronJob->is_active = !$cronJob->is_active;
        $cronJob->save();

        return response()->json([
            'success' => true,
            'message' => $cronJob->is_active ? 'تم تفعيل المهمة المجدولة' : 'تم تعطيل المهمة المجدولة',
            'is_active' => $cronJob->is_active
        ]);
    }

    public function runCronJob($id)
    {
        $cronJob = CronJob::findOrFail($id);

        try {
            // Execute the command
            $output = [];
            $returnCode = 0;
            exec($cronJob->command . ' 2>&1', $output, $returnCode);

            $cronJob->last_run_at = now();
            $cronJob->save();

            if ($returnCode === 0) {
                return response()->json([
                    'success' => true,
                    'message' => 'تم تنفيذ المهمة المجدولة بنجاح',
                    'output' => implode("\n", $output)
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'فشل تنفيذ المهمة المجدولة',
                    'output' => implode("\n", $output)
                ], 400);
            }
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في تنفيذ المهمة: ' . $e->getMessage()
            ], 400);
        }
    }

    public function syncCrontab()
    {
        try {
            Artisan::call('app:sync-crontab');
            $output = Artisan::output();

            return response()->json([
                'success' => true,
                'message' => 'تمت مزامنة المهام من crontab بنجاح',
                'output' => $output
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'خطأ في المزامنة: ' . $e->getMessage()
            ], 400);
        }
    }

    // Maintenance Mode Management (times are typed and shown in store time, stored in UTC)
    public function getMaintenanceSettings()
    {
        return response()->json([
            'maintenance_mode' => Setting::get('maintenance_mode', false),
            'maintenance_type' => Setting::get('maintenance_type', 'maintenance'),
            'state' => MaintenanceWindow::state(),
            'from' => MaintenanceWindow::display(MaintenanceWindow::from()),
            'until' => MaintenanceWindow::display(MaintenanceWindow::until()),
            'timezone' => MaintenanceWindow::timezone(),
        ]);
    }

    public function updateMaintenanceSettings(Request $request)
    {
        $request->validate([
            'maintenance_mode' => 'required|boolean',
            'maintenance_type' => 'required|in:maintenance,coming_soon',
            'maintenance_from' => 'nullable|date',
            'maintenance_until' => 'nullable|date',
        ]);

        if ($error = $this->saveMaintenanceWindow($request->maintenance_from, $request->maintenance_until)) {
            return response()->json(['success' => false, 'message' => $error], 422);
        }

        Setting::set('maintenance_mode', $request->boolean('maintenance_mode'), 'boolean', 'maintenance');
        Setting::set('maintenance_type', $request->maintenance_type, 'string', 'maintenance');

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث إعدادات الصيانة بنجاح',
        ]);
    }

    public function enableMaintenance(Request $request)
    {
        $request->validate([
            'type' => 'required|in:maintenance,coming_soon',
            'from' => 'nullable|date',
            'until' => 'nullable|date',
        ]);

        if ($error = $this->saveMaintenanceWindow($request->from, $request->until)) {
            return response()->json(['success' => false, 'message' => $error], 422);
        }

        Setting::set('maintenance_mode', true, 'boolean', 'maintenance');
        Setting::set('maintenance_type', $request->type, 'string', 'maintenance');

        $label = $request->type === 'coming_soon' ? 'وضع "قريباً"' : 'وضع الصيانة';
        $from = MaintenanceWindow::display(MaintenanceWindow::from());

        return response()->json([
            'success' => true,
            'message' => MaintenanceWindow::state() === MaintenanceWindow::SCHEDULED
                ? "تمت جدولة {$label}: يبدأ {$from['text']} بتوقيت مصر"
                : "تم تفعيل {$label} بنجاح",
        ]);
    }

    public function disableMaintenance()
    {
        MaintenanceWindow::turnOff();

        return response()->json([
            'success' => true,
            'message' => 'تم تعطيل وضع الصيانة بنجاح',
        ]);
    }

    /**
     * Check and store the start and end times (empty = none). A start time in the past means "now".
     * Returns an error message, or null when saved.
     */
    private function saveMaintenanceWindow(?string $fromInput, ?string $untilInput): ?string
    {
        $from = MaintenanceWindow::parse(MaintenanceWindow::fromInput($fromInput));
        $until = MaintenanceWindow::parse(MaintenanceWindow::fromInput($untilInput));

        if ($from && $from->lessThanOrEqualTo(now())) {
            $from = null;
        }
        if ($until && $until->lessThanOrEqualTo(now())) {
            return 'وقت الانتهاء لازم يكون بعد الوقت الحالي';
        }
        if ($from && $until && $until->lessThanOrEqualTo($from)) {
            return 'وقت الانتهاء لازم يكون بعد وقت البداية';
        }

        MaintenanceWindow::put('maintenance_from', $from?->toIso8601ZuluString());
        MaintenanceWindow::put('maintenance_until', $until?->toIso8601ZuluString());

        return null;
    }

    /**
     * Fetch recent SSH login/attempt logs from system log sources.
     */
    protected function getSshLogs(int $limit = 100): array
    {
        $sources = [
            storage_path('logs/sshd.log'),
            '/var/log/auth.log',
            '/var/log/secure',
        ];

        $lines = [];
        foreach ($sources as $path) {
            if (File::exists($path) && File::isReadable($path)) {
                $lines = $this->tailFile($path, $limit * 10);
                break;
            }
        }

        if (empty($lines)) {
            $output = shell_exec('journalctl -u ssh -u sshd -n ' . escapeshellarg($limit) . ' --no-pager 2>/dev/null');
            if (!empty($output)) {
                $lines = explode("\n", trim($output));
            }
        }

        if (empty($lines)) {
            return [];
        }

        $logs = [];
        foreach (array_reverse($lines) as $line) {
            $line = trim($line);
            if ($line === '' || stripos($line, 'sshd') === false) {
                continue;
            }

            $log = $this->parseSshLogLine($line);
            if ($log) {
                $logs[] = $log;
            }

            if (count($logs) >= $limit) {
                break;
            }
        }

        return $logs;
    }

    /**
     * Read the last N lines of a file via tail.
     */
    protected function tailFile(string $path, int $lines = 100): array
    {
        $output = [];
        $returnCode = 0;
        exec('tail -n ' . escapeshellarg($lines) . ' ' . escapeshellarg($path) . ' 2>/dev/null', $output, $returnCode);

        return $returnCode === 0 ? $output : [];
    }

    /**
     * Parse a single SSH log line into structured data.
     */
    protected function parseSshLogLine(string $line): ?array
    {
        if (!preg_match('/^(\S+(?:\s+\d{1,2}\s+\d{2}:\d{2}:\d{2})?)\s+(\S+)\s+(\S+(?:\[\d+\])?:)\s*(.*)$/', $line, $m)) {
            return null;
        }

        $timestampRaw = $m[1];
        $process = rtrim($m[3], ':');
        $message = $m[4];

        $type = 'other';
        $user = null;
        $ip = null;
        $port = null;

        if (preg_match('/Accepted\s+\S+\s+for\s+(?P<user>\S+)\s+from\s+(?P<ip>\S+)(?:\s+port\s+(?P<port>\d+))?/i', $message, $matches)) {
            $type = 'accepted';
            $user = $matches['user'] ?? null;
            $ip = $matches['ip'] ?? null;
            $port = $matches['port'] ?? null;
        } elseif (preg_match('/Failed\s+password\s+for\s+(?:invalid\s+user\s+)?(?P<user>\S+)\s+from\s+(?P<ip>\S+)(?:\s+port\s+(?P<port>\d+))?/i', $message, $matches)) {
            $type = 'failed';
            $user = $matches['user'] ?? null;
            $ip = $matches['ip'] ?? null;
            $port = $matches['port'] ?? null;
        } elseif (preg_match('/Invalid\s+user\s+(?P<user>\S+)\s+from\s+(?P<ip>\S+)(?:\s+port\s+(?P<port>\d+))?/i', $message, $matches)) {
            $type = 'invalid';
            $user = $matches['user'] ?? null;
            $ip = $matches['ip'] ?? null;
            $port = $matches['port'] ?? null;
        } elseif (preg_match('/Connection\s+closed\s+(?:by\s+)?(?:(?:authenticating|invalid)\s+user\s+(?P<user>\S+)\s+)?(?P<ip>\d[\d.:]+)(?:\s+port\s+(?P<port>\d+))?(?:\s+\[preauth\])?/i', $message, $matches)) {
            $type = 'closed';
            $user = $matches['user'] ?? null;
            if ($user === '') {
                $user = null;
            }
            $ip = $matches['ip'] ?? null;
            $port = $matches['port'] ?? null;
        } elseif (preg_match('/Disconnect(?:ed|ing)\s+(?:from\s+)?(?:authenticating\s+user\s+|invalid\s+user\s+)?(?P<user>\S+)?\s+(?P<ip>\d[\d.:]+)(?:\s+port\s+(?P<port>\d+))?(?:\s+\[preauth\])?/i', $message, $matches)) {
            $type = 'disconnected';
            $user = $matches['user'] ?? null;
            if ($user === '') {
                $user = null;
            }
            $ip = $matches['ip'] ?? null;
            $port = $matches['port'] ?? null;
        } elseif (preg_match('/authentication\s+failure\b/i', $message, $matches)) {
            $type = 'auth_failure';
            if (preg_match('/rhost=(?P<ip>\S+)/', $message, $m2)) {
                $ip = $m2['ip'];
            }
            if (preg_match('/user=(?P<user>\S+)/', $message, $m2)) {
                $user = $m2['user'];
            } elseif (preg_match('/logname=(?P<user>[^\s;]+)/', $message, $m2) && $m2['user'] !== '') {
                $user = $m2['user'];
            }
        }

        return [
            'timestamp' => $this->formatSshTimestamp($timestampRaw),
            'timestampRaw' => $timestampRaw,
            'process' => $process,
            'message' => $message,
            'type' => $type,
            'user' => $user,
            'ip' => $ip,
            'port' => $port,
        ];
    }

    /**
     * Format an SSH log timestamp to the application timezone.
     */
    protected function formatSshTimestamp(string $raw): string
    {
        try {
            return Carbon::parse($raw)->tz(config('app.timezone'))->format('Y-m-d H:i:s');
        } catch (\Exception $e) {
            return $raw;
        }
    }
}
