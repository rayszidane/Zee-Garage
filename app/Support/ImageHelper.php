<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageHelper
{
    /**
     * Resolve full URL for either local uploaded path or external URL.
     */
    public static function resolve(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }

        return asset($path);
    }

    /**
     * Store an uploaded image under public/uploads/{folder} and return relative path.
     */
    public static function upload(UploadedFile $file, string $folder): string
    {
        $targetDir = public_path('uploads/' . $folder);
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move($targetDir, $filename);

        return 'uploads/' . $folder . '/' . $filename;
    }

    /**
     * Delete a user-uploaded file inside public/uploads/ if it exists.
     */
    public static function deleteIfLocal(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'uploads/')) {
            return;
        }

        $fullPath = public_path($path);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }
}
