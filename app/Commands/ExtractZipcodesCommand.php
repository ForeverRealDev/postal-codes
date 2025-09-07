<?php

namespace App\Commands;

use \Exception;

use App\Enums\CountryCode;
use App\Services\ArchiveService;
use Illuminate\Support\Facades\File;
use LaravelZero\Framework\Commands\Command;

/**
 * Console command to extract geographic data files from their respective country ZIP archives.
 *
 * This command iterates through all defined country codes, verifies the existence and integrity
 * of the corresponding ZIP file in the source directory, and extracts the contents.
 * Non-ZIP files are cleaned up before extraction begins to ensure a fresh, clean process.
 *
 * @package App\Commands
 */
class ExtractZipcodesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zipcodes:extract
        {--source-dir=storage/app/data : The directory where source zip files will be stored and extracted.}
    ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Extracts all downloaded country ZIP archives into the source directory.';

    /**
     * Executes the console command.
     *
     * @param ArchiveService $archiveService The service responsible for ZIP file handling.
     * @return int
     * @throws Exception
     */
    public function handle(
        ArchiveService $archiveService
    ): int {
        $sourceDir = $this->option('source-dir');

        if (!File::isDirectory($sourceDir)) {
            $this->info(
                "Creating source directory: " .
                "<comment>{$sourceDir}</comment>"
            );

            if (!File::makeDirectory($sourceDir, 0755, true)) {
                $this->error(
                    "Failed to create source directory: {$sourceDir}"
                );

                return self::FAILURE;
            }
        }

        $this->line('');
        $this->components->info(
            "Cleaning up old extracted files in {$sourceDir}..."
        );

        $filesToDelete = 0;
        $allFiles = File::files($sourceDir);

        foreach ($allFiles as $file) {
            if ($file->getExtension() !== 'zip' 
                && !str_starts_with($file->getFilename(), '.')
            ) {
                File::delete($file->getPathname());

                $filesToDelete++;
            }
        }

        $this->components->info(
            "Deleted <info>{$filesToDelete}</info>".
            " non-zip file(s). Ready for extraction."
        );
        $this->line('');

        $skippedCount = 0;
        $failureCount = 0;
        $datasets = CountryCode::toArray();
        $totalDatasets = count($datasets);

        $this->components->info(
            "Starting extraction of {$totalDatasets} datasets..."
        );

        $progressBar = $this->output->createProgressBar($totalDatasets);
        $progressBar->setFormat(
            "<fg=green>%current%/%max% [%bar%] %percent:3s%%</>\n" .
            "<fg=yellow>Time:</> %elapsed:6s%/%estimated:-6s% <fg=yellow>Memory:</> %memory:6s%\n" .
            "<fg=blue>Processing:</> %message%"
        );
        $progressBar->start();

        foreach ($datasets as $index => $dataset) {
            $target = rtrim($sourceDir, "\/")."/{$dataset}.zip";
            $progress = "[". ($index + 1) . "/{$totalDatasets}]";

            $progressBar->setMessage(
                "<comment>{$dataset}.zip</comment>"
            );

            if (!File::exists($target)) {
                $skippedCount++;
                $progressBar->setMessage(
                    "Skipping ".
                    "<info>{$dataset}</info>: ZIP not found."
                );
                $progressBar->advance();
                continue;
            }

            if (!$archiveService->isZipFileValid($target)) {
                $failureCount++;
                $progressBar->setMessage(
                    "Validation failed for ".
                    "<error>{$dataset}.zip</error>. Skipping."
                );
                $progressBar->advance();
                continue;
            }

            if (!$archiveService->extractZipFile(
                $target, $sourceDir
            )) {
                $failureCount++;
                $progressBar->setMessage(
                    "Failed to extract <error>{$dataset}.zip</error>."
                );
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->line('');

        $successCount = $totalDatasets - $skippedCount - $failureCount;

        $this->components->task('Extraction', fn () => true);

        if ($successCount > 0) {
            $this->components->info(
                "Successfully extracted <info>{$successCount}</info> dataset(s)."
            );
        }

        if ($skippedCount > 0) {
            $this->components->warn(
                "Skipped <comment>{$skippedCount}</comment> dataset(s) (file not found)."
            );
        }

        if ($failureCount > 0) {
            $this->components->error(
                "Failed to extract or validate <error>{$failureCount}</error> dataset(s)."
            );

            return self::FAILURE;
        }

        $this->components->info("Extraction process complete and successful.");

        return self::SUCCESS;
    }
}