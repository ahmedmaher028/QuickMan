<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaUploadService
{
    public function upload(UploadedFile $file, string $directory = 'uploads'): string
    {
        $disk = (string) config('quickman.uploads.disk', 'public');
        $filename = Str::uuid()->toString().'.'.$file->getClientOriginalExtension();

        return $file->storeAs($directory, $filename, $disk);
    }

    public function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        $disk = (string) config('quickman.uploads.disk', 'public');
        if (Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
