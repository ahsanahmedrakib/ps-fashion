<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Media
{
    public const DIRECTORY = 'uploads';

    public static function url(?string $path): ?string
    {
        return filled($path) ? asset($path) : null;
    }

    public static function store(UploadedFile $file, string $directory): string
    {
        $directory = trim(str_replace('\\', '/', $directory), '/');
        $filename = self::originalFilename($file, $directory);

        $file->storeAs($directory, $filename, 'uploads');

        return self::DIRECTORY.'/'.$directory.'/'.$filename;
    }

    private static function originalFilename(UploadedFile $file, string $directory): string
    {
        $original = basename(str_replace('\\', '/', $file->getClientOriginalName()));

        $extension = preg_replace('/[^a-z0-9]/', '', strtolower(pathinfo($original, PATHINFO_EXTENSION))) ?? '';
        $extension = $extension !== '' ? $extension : strtolower($file->extension() ?? '');

        $base = trim(preg_replace('/[\/:*?"<>|]/', '-', trim(pathinfo($original, PATHINFO_FILENAME))) ?? '');
        $base = ltrim($base, '.');

        if ($base === '') {
            return $file->hashName();
        }

        $base = mb_substr($base, 0, 100);
        $suffix = $extension !== '' ? '.'.$extension : '';
        $candidate = $base.$suffix;
        $counter = 2;

        while (Storage::disk('uploads')->exists($directory.'/'.$candidate)) {
            $candidate = $base.'-'.$counter++.$suffix;
        }

        return $candidate;
    }

    public static function delete(?string $path): void
    {
        if (filled($path) && str_starts_with($path, self::DIRECTORY.'/')) {
            Storage::disk('uploads')->delete(Str::after($path, self::DIRECTORY.'/'));
        }
    }
}
