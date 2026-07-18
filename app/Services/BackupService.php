<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use ZipArchive;

class BackupService
{
    protected $backupDisk = 'local';
    protected $backupPath = 'backups';

    public function createDatabaseBackup(): array
    {
        try {
            $filename = 'database_backup_' . date('Y-m-d_His') . '.sql';
            $path = storage_path('app/' . $this->backupPath . '/' . $filename);

            if (!File::exists(dirname($path))) {
                File::makeDirectory(dirname($path), 0755, true);
            }

            $dbConnection = config('database.default');
            $dbConfig = config("database.connections.{$dbConnection}");

            if ($dbConnection === 'sqlite') {
                $dbPath = $dbConfig['database'];
                if (File::exists($dbPath)) {
                    File::copy($dbPath, $path);
                    $size = File::size($path);
                    return [
                        'success' => true,
                        'filename' => $filename,
                        'path' => $path,
                        'size' => $this->formatBytes($size),
                        'type' => 'database',
                        'message' => 'تم إنشاء نسخة احتياطية لقاعدة البيانات بنجاح'
                    ];
                }
            } elseif ($dbConnection === 'mysql') {
                $host = $dbConfig['host'];
                $port = $dbConfig['port'] ?? 3306;
                $database = $dbConfig['database'];
                $username = $dbConfig['username'];
                $password = $dbConfig['password'];

                $command = sprintf(
                    'mysqldump --host=%s --port=%s --user=%s --password=%s --single-transaction --skip-lock-tables %s > %s 2>&1',
                    escapeshellarg($host),
                    escapeshellarg($port),
                    escapeshellarg($username),
                    escapeshellarg($password),
                    escapeshellarg($database),
                    escapeshellarg($path)
                );

                exec($command, $output, $returnVar);

                if ($returnVar === 0 && File::exists($path) && File::size($path) > 0) {
                    $size = File::size($path);
                    return [
                        'success' => true,
                        'filename' => $filename,
                        'path' => $path,
                        'size' => $this->formatBytes($size),
                        'type' => 'database',
                        'message' => 'تم إنشاء نسخة احتياطية لقاعدة البيانات بنجاح'
                    ];
                } else {
                    throw new \Exception('فشل في إنشاء النسخة الاحتياطية: ' . implode("\n", $output));
                }
            }

            throw new \Exception('نوع قاعدة البيانات غير مدعوم للنسخ الاحتياطي');

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'خطأ في إنشاء النسخة الاحتياطية: ' . $e->getMessage()
            ];
        }
    }

    public function createFilesBackup(array $directories = []): array
    {
        try {
            $filename = 'files_backup_' . date('Y-m-d_His') . '.zip';
            $zipPath = storage_path('app/' . $this->backupPath . '/' . $filename);

            if (!File::exists(dirname($zipPath))) {
                File::makeDirectory(dirname($zipPath), 0755, true);
            }

            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \Exception('فشل في إنشاء ملف ZIP');
            }

            if (empty($directories)) {
                $directories = [
                    'storage/app/public',
                    'public/images',
                ];
            }

            $fileCount = 0;
            foreach ($directories as $directory) {
                $fullPath = base_path($directory);
                if (File::exists($fullPath)) {
                    $this->addDirectoryToZip($zip, $fullPath, $directory);
                    $fileCount++;
                }
            }

            $zip->close();

            if (File::exists($zipPath)) {
                $size = File::size($zipPath);
                return [
                    'success' => true,
                    'filename' => $filename,
                    'path' => $zipPath,
                    'size' => $this->formatBytes($size),
                    'type' => 'files',
                    'directories' => $directories,
                    'message' => "تم إنشاء نسخة احتياطية للملفات بنجاح ({$fileCount} مجلد)"
                ];
            }

            throw new \Exception('فشل في إنشاء ملف النسخة الاحتياطية');

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'خطأ في إنشاء النسخة الاحتياطية للملفات: ' . $e->getMessage()
            ];
        }
    }

    public function createFullBackup(): array
    {
        try {
            $dbBackup = $this->createDatabaseBackup();
            $filesBackup = $this->createFilesBackup();

            $filename = 'full_backup_' . date('Y-m-d_His') . '.zip';
            $zipPath = storage_path('app/' . $this->backupPath . '/' . $filename);

            $zip = new ZipArchive();
            if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \Exception('فشل في إنشاء ملف النسخة الكاملة');
            }

            if ($dbBackup['success']) {
                $zip->addFile($dbBackup['path'], 'database/' . $dbBackup['filename']);
            }

            if ($filesBackup['success']) {
                $zip->addFile($filesBackup['path'], 'files/' . $filesBackup['filename']);
            }

            $zip->close();

            if ($dbBackup['success']) {
                File::delete($dbBackup['path']);
            }
            if ($filesBackup['success']) {
                File::delete($filesBackup['path']);
            }

            $size = File::size($zipPath);
            return [
                'success' => true,
                'filename' => $filename,
                'path' => $zipPath,
                'size' => $this->formatBytes($size),
                'type' => 'full',
                'message' => 'تم إنشاء نسخة احتياطية كاملة بنجاح'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'خطأ في إنشاء النسخة الاحتياطية الكاملة: ' . $e->getMessage()
            ];
        }
    }

    public function getBackups(): array
    {
        $backupDir = storage_path('app/' . $this->backupPath);
        
        if (!File::exists($backupDir)) {
            return [];
        }

        $files = File::files($backupDir);
        $backups = [];

        foreach ($files as $file) {
            $filename = $file->getFilename();
            $backups[] = [
                'filename' => $filename,
                'path' => $file->getPathname(),
                'size' => $this->formatBytes($file->getSize()),
                'size_bytes' => $file->getSize(),
                'date' => date('Y-m-d H:i:s', $file->getMTime()),
                'timestamp' => $file->getMTime(),
                'type' => $this->getBackupType($filename),
            ];
        }

        usort($backups, function($a, $b) {
            return $b['timestamp'] - $a['timestamp'];
        });

        return $backups;
    }

    public function deleteBackup(string $filename): bool
    {
        $path = storage_path('app/' . $this->backupPath . '/' . $filename);
        
        if (File::exists($path)) {
            return File::delete($path);
        }

        return false;
    }

    public function downloadBackup(string $filename)
    {
        $path = storage_path('app/' . $this->backupPath . '/' . $filename);
        
        if (File::exists($path)) {
            return response()->download($path);
        }

        return null;
    }

    public function restoreDatabase(string $filename): array
    {
        try {
            $path = storage_path('app/' . $this->backupPath . '/' . $filename);
            
            if (!File::exists($path)) {
                throw new \Exception('ملف النسخة الاحتياطية غير موجود');
            }

            $dbConnection = config('database.default');
            $dbConfig = config("database.connections.{$dbConnection}");

            if ($dbConnection === 'sqlite') {
                $dbPath = $dbConfig['database'];
                File::copy($path, $dbPath);
                
                return [
                    'success' => true,
                    'message' => 'تم استعادة قاعدة البيانات بنجاح'
                ];
            } elseif ($dbConnection === 'mysql') {
                $host = $dbConfig['host'];
                $port = $dbConfig['port'] ?? 3306;
                $database = $dbConfig['database'];
                $username = $dbConfig['username'];
                $password = $dbConfig['password'];

                $command = sprintf(
                    'mysql --host=%s --port=%s --user=%s --password=%s %s < %s 2>&1',
                    escapeshellarg($host),
                    escapeshellarg($port),
                    escapeshellarg($username),
                    escapeshellarg($password),
                    escapeshellarg($database),
                    escapeshellarg($path)
                );

                exec($command, $output, $returnVar);

                if ($returnVar === 0) {
                    return [
                        'success' => true,
                        'message' => 'تم استعادة قاعدة البيانات بنجاح'
                    ];
                } else {
                    throw new \Exception('فشل في استعادة قاعدة البيانات: ' . implode("\n", $output));
                }
            }

            throw new \Exception('نوع قاعدة البيانات غير مدعوم للاستعادة');

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'خطأ في استعادة قاعدة البيانات: ' . $e->getMessage()
            ];
        }
    }

    public function cleanOldBackups(int $keepDays = 30): array
    {
        try {
            $backups = $this->getBackups();
            $deleted = 0;
            $cutoffTime = time() - ($keepDays * 24 * 60 * 60);

            foreach ($backups as $backup) {
                if ($backup['timestamp'] < $cutoffTime) {
                    if ($this->deleteBackup($backup['filename'])) {
                        $deleted++;
                    }
                }
            }

            return [
                'success' => true,
                'deleted' => $deleted,
                'message' => "تم حذف {$deleted} نسخة احتياطية قديمة"
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'خطأ في تنظيف النسخ الاحتياطية: ' . $e->getMessage()
            ];
        }
    }

    protected function addDirectoryToZip(ZipArchive $zip, string $path, string $zipPath): void
    {
        $files = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($path),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($files as $file) {
            if (!$file->isDir()) {
                $filePath = $file->getRealPath();
                $relativePath = $zipPath . '/' . substr($filePath, strlen($path) + 1);
                $zip->addFile($filePath, $relativePath);
            }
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

    protected function getBackupType(string $filename): string
    {
        if (Str::contains($filename, 'database')) {
            return 'database';
        } elseif (Str::contains($filename, 'files')) {
            return 'files';
        } elseif (Str::contains($filename, 'full')) {
            return 'full';
        }
        return 'unknown';
    }

    public function getSystemInfo(): array
    {
        return [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'database_type' => config('database.default'),
            'disk_free_space' => $this->formatBytes(disk_free_space(base_path())),
            'disk_total_space' => $this->formatBytes(disk_total_space(base_path())),
            'memory_limit' => ini_get('memory_limit'),
            'max_execution_time' => ini_get('max_execution_time'),
            'upload_max_filesize' => ini_get('upload_max_filesize'),
        ];
    }

    public function optimizeDatabase(): array
    {
        try {
            $dbConnection = config('database.default');
            
            if ($dbConnection === 'mysql') {
                $tables = DB::select('SHOW TABLES');
                $optimized = 0;
                
                foreach ($tables as $table) {
                    $tableName = array_values((array)$table)[0];
                    DB::statement("OPTIMIZE TABLE `{$tableName}`");
                    $optimized++;
                }
                
                return [
                    'success' => true,
                    'message' => "تم تحسين {$optimized} جدول في قاعدة البيانات"
                ];
            } elseif ($dbConnection === 'sqlite') {
                DB::statement('VACUUM');
                
                return [
                    'success' => true,
                    'message' => 'تم تحسين قاعدة البيانات بنجاح'
                ];
            }

            return [
                'success' => false,
                'message' => 'نوع قاعدة البيانات غير مدعوم للتحسين'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'خطأ في تحسين قاعدة البيانات: ' . $e->getMessage()
            ];
        }
    }

    public function clearCache(): array
    {
        try {
            \Artisan::call('cache:clear');
            \Artisan::call('config:clear');
            \Artisan::call('route:clear');
            \Artisan::call('view:clear');

            return [
                'success' => true,
                'message' => 'تم مسح جميع الملفات المؤقتة بنجاح'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'خطأ في مسح الملفات المؤقتة: ' . $e->getMessage()
            ];
        }
    }
}
