<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class ImageService extends BaseService
{
    public function upload(UploadedFile $file, string $folder = "images", string $disk = "public"): string
    {
        return $file->store($folder, $disk);
    }

    public function uploadMultiple(array $files, string $folder = "images", string $disk = "public"): array
    {
        $paths = [];
        foreach ($files as $file) {
            $paths[] = $this->upload($file, $folder, $disk);
        }
        return $paths;
    }

    public function delete(string $path, string $disk = "public"): bool
    {
        if ($path && Storage::disk($disk)->exists($path)) {
            return Storage::disk($disk)->delete($path);
        }
        return false;
    }

    public function getUrl(string $path, string $disk = "public"): string
    {
        return asset("storage/" . $path);
    }

    public function uploadFromUrl(string $url, string $folder = "images", string $disk = "public"): ?string
    {
        try {
            $contents = file_get_contents($url);
            $name = $folder . "/" . uniqid() . ".jpg";
            Storage::disk($disk)->put($name, $contents);
            return $name;
        } catch (\Exception $e) {
            return null;
        }
    }
}