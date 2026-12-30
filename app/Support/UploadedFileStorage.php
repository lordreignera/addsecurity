<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class UploadedFileStorage
{
    public static function store(UploadedFile $file, string $directory, string $disk, string $field): string
    {
        try {
            $path = $file->store($directory, $disk);
        } catch (Throwable $exception) {
            Log::error('Uploaded file could not be stored.', [
                'disk' => $disk,
                'directory' => $directory,
                'field' => $field,
                'exception' => $exception::class,
            ]);

            throw ValidationException::withMessages([
                $field => 'The upload could not be saved. Check that the storage directory is writable and has free space, then try again.',
            ]);
        }

        if (! is_string($path) || $path === '') {
            throw ValidationException::withMessages([
                $field => 'The upload could not be saved. Check that the storage directory is writable and has free space, then try again.',
            ]);
        }

        return $path;
    }
}
