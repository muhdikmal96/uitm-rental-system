<?php

use Illuminate\Support\Facades\Storage;

if (!function_exists('media_url')) {
    /**
     * Resolve a public media path (local public disk or Cloudflare R2/S3) to a browser-accessible URL.
     */
    function media_url(?string $path): ?string
    {
        if (empty($path)) {
            return null;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, 'data:')) {
            return $path;
        }

        return Storage::disk('public')->url(ltrim($path, '/'));
    }
}

if (!function_exists('private_storage_disk')) {
    /**
     * Resolve the private storage disk: S3/R2 when configured for persistent cloud storage, otherwise local private disk.
     */
    function private_storage_disk(): string
    {
        if (
            config('filesystems.disks.public.driver') === 's3'
            && !empty(config('filesystems.disks.s3.bucket'))
        ) {
            return 's3';
        }

        return 'local';
    }
}

if (!function_exists('stream_private_or_legacy_file')) {
    /**
     * Stream a sensitive file from private storage (with safe fallback to legacy public/R2 paths) using no-cache headers.
     */
    function stream_private_or_legacy_file(?string $path): \Symfony\Component\HttpFoundation\Response
    {
        if (empty($path) || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            abort(404, 'Document not found.');
        }

        $relativePath = ltrim($path, '/');
        $disks = array_values(array_unique([private_storage_disk(), 'local', 'public']));

        foreach ($disks as $disk) {
            if (Storage::disk($disk)->exists($relativePath)) {
                $bytes = Storage::disk($disk)->get($relativePath);
                $mimeType = Storage::disk($disk)->mimeType($relativePath) ?: 'application/octet-stream';

                return response($bytes, 200, [
                    'Content-Type' => $mimeType,
                    'Content-Disposition' => 'inline; filename="' . addslashes(basename($relativePath)) . '"',
                    'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0, private',
                    'Pragma' => 'no-cache',
                    'Expires' => '0',
                    'X-Content-Type-Options' => 'nosniff',
                    'X-Robots-Tag' => 'noindex, nofollow, noarchive',
                ]);
            }
        }

        abort(404, 'Document not found.');
    }
}

if (!function_exists('delete_private_or_legacy_file')) {
    /**
     * Delete a sensitive file from whichever private or legacy disk currently holds it.
     */
    function delete_private_or_legacy_file(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        $relativePath = ltrim($path, '/');
        foreach (array_values(array_unique([private_storage_disk(), 'local', 'public'])) as $disk) {
            if (Storage::disk($disk)->exists($relativePath)) {
                Storage::disk($disk)->delete($relativePath);
            }
        }
    }
}
