<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PublicStorageController extends Controller
{
    /**
     * Serve files stored on the public disk when requests pass through Laravel
     * (such as php artisan serve or environments without web-server rewrites).
     */
    public function show(string $path): BinaryFileResponse
    {
        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if ($normalized === '' || str_contains($normalized, '..') || str_contains($normalized, "\0")) {
            abort(404);
        }

        foreach (explode('/', $normalized) as $segment) {
            if ($segment === '' || str_starts_with($segment, '.')) {
                abort(404);
            }
        }

        $disk = Storage::disk('public');

        if (! $disk->exists($normalized)) {
            abort(404);
        }

        $publicRoot = realpath($disk->path(''));
        $publicFile = realpath($disk->path($normalized));

        if ($publicRoot === false || $publicFile === false || ! str_starts_with($publicFile, $publicRoot.DIRECTORY_SEPARATOR)) {
            abort(404);
        }

        return response()->file($publicFile);
    }
}
