<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class DownloadService
{
    /**
     * Downloads a file from a remote source to a local target path.
     * Uses HTTP::sink() to stream the download directly to the file.
     *
     * @param string $source
     * @param string $target
     * @return bool
     */
    public function downloadFile(
        string $source, string $target
    ): bool {
        // Download the file to a temporary location**
        // Use HTTP::sink() for large files to stream directly to a file
        return !Http::sink($target)->get($source)->failed();
    }
}