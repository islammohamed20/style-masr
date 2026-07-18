<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\BackupService;
use App\Models\CronJob;
use Illuminate\Http\Request;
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

        return view('admin.maintenance.index', compact(
            'backups', 'systemInfo', 'databaseSize', 'storageSize', 'fullInfo', 'cronJobs'
        ));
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

    // Maintenance Mode Management
    public function getMaintenanceSettings()
    {
        return response()->json([
            'maintenance_mode' => Setting::get('maintenance_mode', false),
            'maintenance_type' => Setting::get('maintenance_type', 'maintenance'),
            'maintenance_until' => Setting::get('maintenance_until'),
        ]);
    }

    public function updateMaintenanceSettings(Request $request)
    {
        $request->validate([
            'maintenance_mode' => 'required|boolean',
            'maintenance_type' => 'required|in:maintenance,coming_soon',
            'maintenance_until' => 'nullable|date',
        ]);

        Setting::set('maintenance_mode', $request->maintenance_mode, 'boolean', 'maintenance');
        Setting::set('maintenance_type', $request->maintenance_type, 'string', 'maintenance');

        if ($request->maintenance_until) {
            Setting::set('maintenance_until', $request->maintenance_until, 'string', 'maintenance');
        } else {
            Setting::where('key', 'maintenance_until')->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث إعدادات الصيانة بنجاح',
        ]);
    }

    public function enableMaintenance(Request $request)
    {
        $request->validate([
            'type' => 'required|in:maintenance,coming_soon',
            'until' => 'nullable|date',
        ]);

        Setting::set('maintenance_mode', true, 'boolean', 'maintenance');
        Setting::set('maintenance_type', $request->type, 'string', 'maintenance');

        if ($request->until) {
            Setting::set('maintenance_until', $request->until, 'string', 'maintenance');
        }

        return response()->json([
            'success' => true,
            'message' => $request->type === 'coming_soon' 
                ? 'تم تفعيل وضع "قريباً" بنجاح' 
                : 'تم تفعيل وضع الصيانة بنجاح',
        ]);
    }

    public function disableMaintenance()
    {
        Setting::set('maintenance_mode', false, 'boolean', 'maintenance');
        Setting::where('key', 'maintenance_until')->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم تعطيل وضع الصيانة بنجاح',
        ]);
    }
}
