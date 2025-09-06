<?php

namespace App\Commands;

use App\Enums\CountryCode;
use Illuminate\Support\Str;
use App\Services\ArchiveService;
use App\Services\DownloadService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use LaravelZero\Framework\Commands\Command;

/**
 * Command to download and store GeoName zip code datasets.
 *
 * This command iterates over a comprehensive list of 2-letter ISO country codes,
 * downloads the corresponding ZIP file from the GeoName server, and stores it
 * in the specified source directory, skipping files that already exist. It
 * also validates the downloaded files and retries corrupted downloads up to a limit.
 */
class DownloadZipcodesCommand extends Command
{
    /**
     * The base URL for fetching the GeoName zip code files.
     * 
     * @var string
     */
    protected string $baseUrl = "https://download.geonames.org/export/zip";

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zipcodes:download
        {--source-dir=storage/app/data : The directory where source zip files will be stored.}
    ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Downloads the GeoName zip code dataset ZIP files for all supported countries.';

    /**
     * Execute the console command.
     *
     * This method ensures the target directory exists and then iterates through
     * all defined country datasets, downloading the corresponding ZIP file
     * if it does not already exist locally.
     *
     * @param DownloadService $downloadService
     * @param ArchiveService $archiveService
     * @return int
     */
    public function handle(
        DownloadService $downloadService, 
        ArchiveService $archiveService
    ): int {
        $attempt = 1;
        $maxAttempts = 3;
        $sourceDir = $this->option('source-dir');

        if (!File::isDirectory($sourceDir)) {
            $this->info(
                "Creating source directory: ".
                "<comment>{$sourceDir}</comment>"
            );

            File::makeDirectory($sourceDir, 0755, true);
        }

        /** 
         * @var Collection<int,string> $invalidFiles
         */
        $invalidFiles = collect([]);

        do {
            $skippedCount = 0;
            $datasetsToDownload = [];

            $this->newLine();
            $this->comment(
                "--- Starting Download/Validation Attempt #{$attempt} of {$maxAttempts} ---"
            );
            $this->comment('Checking existing files before starting download...');

            foreach (CountryCode::toArray() as $dataset) {
                $target = rtrim($sourceDir, "\/")."/{$dataset}.zip";

                if (File::exists($target)) {
                    $skippedCount++;
                } else {
                    $datasetsToDownload[] = $dataset;
                }
            }

            if ($skippedCount > 0) {
                $this->line(
                    "<info>Skipped {$skippedCount} datasets</info>: ".
                    'Files already exist locally.'
                );
            }

            if (empty($datasetsToDownload)) {
                $this->info(
                    'All required datasets are present locally.'
                );

                break;
            }

            $this->newLine();
            $this->info(Str::replace(
                "{COUNT}", count($datasetsToDownload),
                "Starting download of {COUNT} new datasets..."
            ));

            $this->withProgressBar($datasetsToDownload, 
                function ($dataset) use ($sourceDir, $downloadService) {
                    $target = rtrim($sourceDir, "\/")."/{$dataset}.zip";
                    $source = rtrim($this->baseUrl, "/")."/{$dataset}.zip";

                    $this->output->write(" <comment>{$dataset}.zip</comment>");

                    $downloadService->downloadFile($source, $target);
                }
            );

            $this->newLine(2);
            $this->comment('Running validation check...');

            $invalidFiles = collect(CountryCode::toArray())->filter(
                function($dataset) use ($sourceDir, $archiveService) {
                    $target = rtrim($sourceDir, "\/")."/{$dataset}.zip";

                    if (!File::exists($target)) {
                        return false;
                    }

                    if (!$archiveService->isZipFileValid($target)) {
                        $this->warn(
                            "Corruption detected: ".
                            "Deleting invalid file {$dataset}.zip"
                        );

                        File::delete($target);

                        return true;
                    }

                    return false;
                }
            );

            if ($invalidFiles->isNotEmpty()) {
                $this->warn(
                    "Found and deleted {$invalidFiles->count()} ".
                    "corrupted files. Retrying download..."
                );
            } else {
                $this->info('All files validated successfully.');
            }

            $attempt++;

            if ($attempt > $maxAttempts && $invalidFiles->isNotEmpty()) {
                $this->error(
                    "Failed to download and validate all ".
                    "datasets after {$maxAttempts} attempts. ".
                    "Please check network connection or source URL."
                );

                break;
            }

        } while ($invalidFiles->isNotEmpty() && $attempt <= $maxAttempts);

        $this->info(
            'Process complete. All necessary datasets are validated and ready.'
        );

        return ($invalidFiles->isEmpty() ? self::SUCCESS : self::FAILURE);
    }
}