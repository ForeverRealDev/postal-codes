<?php

namespace App\Services;

use \Exception;
use \ZipArchive;

class ArchiveService
{
    /**
     * Quickly verifies the integrity of a ZIP file.
     *
     * @param string $filePath
     * @return bool
     */
    public function isZipFileValid(string $filePath): bool
    {
        $zip = new ZipArchive;

        if ($zip->open($filePath) === true) {
            $zip->close();
            return true;
        }

        return false;
    }

    /**
     * Extracts a ZIP archive to a specified destination directory.
     *
     * @param string $zipFilePath
     * @param string $destinationPath
     * @return bool
     */
    public function extractZipFile(
        string $zipFilePath, string $destinationPath
    ): bool {
        $zip = new ZipArchive();

        if ($zip->open($zipFilePath)) {
            $zip->extractTo($destinationPath); 
            $zip->close();

            return true;
        } 

        throw new Exception("Could not open ZIP file: " . $zipFilePath);
    }

    /**
     * Quickly verifies the integrity of a GZIP file.
     *
     * It opens the file using gzopen and attempts to read a small amount of data.
     * If the file is corrupted or not a valid GZIP, gzread will often fail or
     * the file will not open correctly.
     *
     * @param string $filePath
     * @return bool
     */
    public function isGzipFileValid(string $filePath): bool
    {
        // Check if the file exists and is readable first.
        if (!file_exists($filePath) || !is_readable($filePath)) {
            return false;
        }

        $gz_handle = @gzopen($filePath, 'rb');

        if ($gz_handle === false) {
            // Failed to open, likely not a GZIP file or corrupt header.
            return false;
        }

        // Try to read a small amount of data. This forces the function to process
        // the header and start decompression, which checks for internal consistency.
        $data = @gzread($gz_handle, 1024);

        @gzclose($gz_handle);

        // If data reading failed or returned empty unexpectedly, it may be corrupt.
        // In a corrupted file, $data is often false or an empty string after a read attempt.
        return ($data !== false);
    }

    /**
     * Extracts the content of a Gzip (.gz) file to a specified destination path.
     *
     * @param string $sourcePath
     * @param string $destinationPath
     * @return void
     * @throws Exception
     */
    public function extractGzipFile(
        string $sourcePath, string $destinationPath
    ): void {
        $file = gzopen($sourcePath, 'rb');
        if ($file === false) {
            throw new Exception(
                "Failed to open Gzip file for reading: {$sourcePath}"
            );
        }

        $out_file = fopen($destinationPath, 'wb');

        if ($out_file === false) {
            gzclose($file);

            throw new Exception(
                "Failed to open destination file for writing: {$destinationPath}"
            );
        }

        while (!gzeof($file)) {
            fwrite($out_file, gzread($file, 4096));
        }

        fclose($out_file); gzclose($file);
    }
}