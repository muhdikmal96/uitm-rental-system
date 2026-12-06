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
