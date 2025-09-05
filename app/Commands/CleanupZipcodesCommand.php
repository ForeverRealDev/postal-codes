<?php

namespace App\Commands;

use App\Enums\CountryCode;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use LaravelZero\Framework\Commands\Command;

class CleanupZipcodesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zipcodes:cleanup
        {--target-dir=data : The directory where output files are located.}
        {--source-dir=storage/app/data : The directory where source files are stored.}
        {--keep-output : Keep the generated JSON, XML, and CSV files, only deleting the source TXT file.}
    ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cleans up the source ZIP archives, the merged TXT file, and optionally the generated output files.';

    /**
     * Execute the console command.
     *
     * This method executes the cleanup logic in three main phases:
     * 1. Deletes all country-specific ZIP archives from the source directory.
     * 2. Optionally deletes all generated output files from the target directory,
     * unless the `--keep-output` flag is set.
     *
     * @return int
     */
    public function handle(): int
    {
        $deletedCount = 0;
        $sourceDir = $this->option('source-dir');
        $targetDir = $this->option('target-dir');
        $keepOutput = $this->option('keep-output');

        $this->info("Starting cleanup.");
        $this->info("Source directory: {$sourceDir}");
        $this->info("Target directory: {$targetDir}");

        $this->newLine();
        $this->info(
            "Deleting readme TXT file (*.txt) from '{$sourceDir}'..."
        );
        $readmeDeletedCount = 0;

        if (File::exists(rtrim($sourceDir, "\/")."/readme.txt")) {
            File::delete(rtrim($sourceDir, "\/")."/readme.txt");
            $readmeDeletedCount++;
        }

        $this->info(
            "Deleted {$readmeDeletedCount} readme TXT file."
        );
        $deletedCount += $readmeDeletedCount;

        $this->newLine();
        $this->info(
            "Deleting GeoName country ZIP archives (*.zip) from '{$sourceDir}'..."
        );
        $zipDeletedCount = 0;

        foreach (CountryCode::toArray() as $dataset) {
            $zipPath = rtrim($sourceDir, "\/")."/{$dataset}.zip";

            if (File::exists($zipPath)) {
                File::delete($zipPath);
                $zipDeletedCount++;
            }
        }

        $this->info(
            "Deleted {$zipDeletedCount} source ZIP archives."
        );
        $deletedCount += $zipDeletedCount;

        $this->newLine();
        $this->info(
            "Deleting GeoName country TXT files (*.txt) from '{$sourceDir}'..."
        );
        $txtDeletedCount = 0;

        foreach (CountryCode::toArray() as $dataset) {
            $zipPath = rtrim($sourceDir, "\/")."/{$dataset}.txt";

            if (File::exists($zipPath)) {
                File::delete($zipPath);
                $txtDeletedCount++;
            }
        }

        $this->info(
            "Deleted {$txtDeletedCount} source TXT files."
        );
        $deletedCount += $txtDeletedCount;

        $this->newLine();

        if (!$keepOutput) {
            $this->info(
                "Deleting all generated output files from '{$targetDir}'..."
            );

            if (File::isDirectory($targetDir)) {
                $files = File::files($targetDir);
                $filesToDelete = 0;

                foreach ($files as $file) {
                    $filename = $file->getFilename();

                    if (Str::contains(
                        $filename, CountryCode::toArray()
                    )) {
                        File::delete($file->getPathname());

                        $filesToDelete++;
                    }
                }

                $deletedCount += $filesToDelete;
                $this->info(
                    "Deleted {$filesToDelete} generated output files from '{$targetDir}'."
                );
            } else {
                $this->warn(
                    "Target directory '{$targetDir}' not found, skipping output cleanup."
                );
            }
        } else {
            $this->warn("Keeping generated output files in '{$targetDir}' as requested.");
        }

        $this->newLine();

        $this->info(($deletedCount <= 0) 
            ? "Cleanup complete. No files were deleted." : "Cleanup complete. Total files deleted: {$deletedCount}."
        );

        return self::SUCCESS;
    }
}