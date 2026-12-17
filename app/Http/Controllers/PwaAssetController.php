<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PwaAssetController extends Controller
{
    public function manifest(): BinaryFileResponse
    {
        return $this->publicFile('manifest.webmanifest', 'application/manifest+json');
    }

    public function serviceWorker(): BinaryFileResponse
    {
        $response = $this->publicFile('sw.js', 'application/javascript; charset=UTF-8');
        $response->headers->set('Service-Worker-Allowed', '/');

        return $response;
    }

    public function offline(): BinaryFileResponse
    {
        return $this->publicFile('offline.html', 'text/html; charset=UTF-8');
    }

    public function icon(string $icon): BinaryFileResponse|Response
    {
        if (! in_array($icon, ['icon-192.png', 'icon-512.png'], true)) {
            abort(404);
        }

        $relativePath = is_file(public_path('images/'.$icon))
            ? 'images/'.$icon
            : 'icons/'.$icon;

        return $this->publicFile($relativePath, 'image/png');
    }

    private function publicFile(string $relativePath, string $contentType): BinaryFileResponse
    {
        $path = public_path($relativePath);
        if (! is_file($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => $contentType,
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
