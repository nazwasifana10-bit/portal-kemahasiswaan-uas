<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    public static function disk(): string
    {
        return (string) config('portal.media_disk', 'public');
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, self::disk());
    }

    public static function delete(?string $path): void
    {
        if (self::isStored($path)) {
            Storage::disk(self::disk())->delete($path);
        }
    }

    public static function isStored(?string $path): bool
    {
        return filled($path) && ! self::isLegacyPath($path);
    }

    public static function url(?string $path, ?string $fallback = null): ?string
    {
        if (blank($path)) {
            return filled($fallback) ? asset($fallback) : null;
        }

        if (self::isLegacyPath($path)) {
            return Str::startsWith($path, ['http://', 'https://', '//']) ? $path : asset($path);
        }

        return Storage::disk(self::disk())->url($path);
    }

    private static function isLegacyPath(string $path): bool
    {
        return Str::startsWith($path, ['http://', 'https://', '//', 'images/']);
    }
}
