<?php

namespace App\Commands;

use Illuminate\Support\Facades\File;
use LaravelZero\Framework\Commands\Command;

class CheckDiskSpaceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'check:diskspace
        {--target-dir=data : The directory path to check for free space for output files.}
        {--source-dir=storage/app/data : The directory path to check for free space for source/temp files.}
        {--required-gb=2 : The minimum required free space in gigabytes.}
    ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks if both the source and target directories have sufficient free disk space.';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
    {
        $overallSuccess = true;

        $targetDir = $this->option('target-dir');
        $sourceDir = $this->option('source-dir');

        if (!File::isDirectory($sourceDir)) {
            $this->info(
                "Creating source directory: ".
                "<comment>{$sourceDir}</comment>"
            );

            File::makeDirectory($sourceDir, 0755, true);
        }

        if (!File::isDirectory($targetDir)) {
            $this->info(
                "Creating target directory: ".
                "<comment>{$targetDir}</comment>"
            );

            File::makeDirectory($targetDir, 0755, true);
        }

        $requiredGB = (float) $this->option('required-gb');
        $requiredBytes = $requiredGB * 1024 * 1024 * 1024;

        $this->newLine();
        $this->info(
            "--- Checking Source Directory ---"
        );
        $sourceSuccess = $this->validateDiskSpace(
            $sourceDir, $requiredBytes, $requiredGB
        );
        $overallSuccess = $overallSuccess && $sourceSuccess;
        $this->newLine();

        $this->info(
            "--- Checking Target Directory ---"
        );
        $targetSuccess = $this->validateDiskSpace(
            $targetDir, $requiredBytes, $requiredGB
        );
        $overallSuccess = $overallSuccess && $targetSuccess;
        $this->newLine();

        if ($overallSuccess) {
            $this->info(
                "✅ COMMAND SUCCESS: ".
                "All required disk space checks passed."
            );

            return self::SUCCESS;
        }

        $this->error(
            "❌ COMMAND FAILURE: One or more disk space checks failed."
        );

        return self::FAILURE;
    }

    /**
     * Checks if a given directory has the required free disk space.
     *
     * @param string $directory
     * @param float $requiredBytes
     * @param float $requiredGB
     * @return bool
     */
    protected function validateDiskSpace(
        string $directory, float $requiredBytes, float $requiredGB
    ): bool {
        if (!File::isDirectory($directory)) {
            $this->error(
                "Directory Check Failed: '{$directory}' ".
                "does not exist or is not a directory."
            );

            return false;
        }

        $freeBytes = disk_free_space($directory);

        if ($freeBytes === false) {
            $this->error(
                "Disk Space Retrieval Failed: Could not".
                " get free space for '{$directory}'. Check permissions."
            );

            return false;
        }

        $freeGB = round(
            $freeBytes / (1024 * 1024 * 1024), 2
        );

        $this->comment("Directory: {$directory}");

        if ($freeBytes >= $requiredBytes) {
            $this->info(
                "✅ PASS: Sufficient disk space found."
            );
            $this->comment(
                "Available: {$freeGB} GB | Required: {$requiredGB} GB"
            );

            return true;
        }

        $this->error("❌ FAIL: Insufficient disk space for the operation.");
        $this->comment("Available: {$freeGB} GB | Required: {$requiredGB} GB");

        return false;
    }
}