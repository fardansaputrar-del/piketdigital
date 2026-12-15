<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ImageUpload
{
    /**
     * Store an uploaded image in a way that persists across serverless deployments.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        if (self::shouldUseS3()) {
            $path = $file->store($directory, 's3');

            return Storage::disk('s3')->url($path);
        }

        if (self::isServerless()) {
            $mime = $file->getMimeType() ?: 'image/jpeg';
            $contents = file_get_contents($file->getRealPath());

            return 'data:'.$mime.';base64,'.base64_encode($contents);
        }

        return $file->store($directory, 'public');
    }

    /**
     * Delete a stored image if it resides on the local public disk.
     */
    public static function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'data:') || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    private static function isServerless(): bool
    {
        return isset($_ENV['VERCEL']) || isset($_SERVER['VERCEL']);
    }

    private static function shouldUseS3(): bool
    {
        return config('filesystems.default') === 's3'
            && filled(config('filesystems.disks.s3.bucket'))
            && filled(config('filesystems.disks.s3.key'));
    }
}
