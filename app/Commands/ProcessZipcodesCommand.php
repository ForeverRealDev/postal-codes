<?php

namespace App\Commands;

use \Exception;

use App\Enums\CountryCode;
use App\Services\ZipcodeService;
use Illuminate\Support\Facades\File;
use LaravelZero\Framework\Commands\Command;

/**
 * Console command to process raw zipcode data.
 * * This command reads the extracted .txt files for each country, processes the data
 * using the ZipcodeService, and exports the structured information into the
 * specified target directory.
 *
 * @package App\Commands
 */
class ProcessZipcodesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zipcodes:process
        {--source-dir=storage/app/data : The directory where source country .txt files are stored.}
        {--target-dir=data : The directory where output files are written to.}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Parses country-specific .txt files and exports structured zipcode data.';

    /**
     * Executes the console command.
     *
     * @param ZipcodeService $service
     * @return int
     * @throws Exception
     */
    public function handle(ZipcodeService $service): int
    {
        $sourceDir = $this->option('source-dir');
        $targetDir = $this->option('target-dir');

        $datasets = CountryCode::toArray();
        $totalDatasets = count($datasets);

        $failureCount = 0;
        $processedCount = 0;

        $this->components->info(
            'Starting zipcode data processing.'
        );
        $this->components->info(
            "Source directory: <comment>{$sourceDir}</comment>"
        );
        $this->components->info(
            "Target directory: <comment>{$targetDir}</comment>"
        );

        if (!File::isDirectory($targetDir)) {
            $this->info(
                "Creating target directory: ".
                "<comment>{$targetDir}</comment>"
            );

            if (!File::makeDirectory($targetDir, 0755, true)) {
                $this->components->error(
                    "Failed to create target directory: {$targetDir}"
                );

                return self::FAILURE;
            }
        }

        $this->components->warn(
            "Setting memory limit to unlimited (-1) for handling large files."
        );
        ini_set('memory_limit', '-1');

        $this->line('');
        $this->components->info(
            "Processing {$totalDatasets} country datasets..."
        );

        // 2. Initialize Progress Bar
        $progressBar = $this->output->createProgressBar($totalDatasets);
        $progressBar->setFormat(
            "<fg=green>%current%/%max% [%bar%] %percent:3s%%</>\n" .
            "<fg=yellow>Time:</> %elapsed:6s%/%estimated:-6s% <fg=yellow>Memory:</> %memory:6s%\n" .
            "<fg=blue>Processing:</> %message%"
        );
        $progressBar->start();

        foreach ($datasets as $dataset) {
            $targetFilePath = rtrim($sourceDir, "\/")."/{$dataset}.txt";

            $progressBar->setMessage(
                "<comment>{$dataset}.txt</comment>"
            );

            if (!File::exists($targetFilePath)) {
                $progressBar->setMessage(
                    "Skipping <info>{$dataset}</info>: Input file not found."
                );
                $progressBar->advance();

                continue;
            }

            try {
                $service->exportCountryData(
                    $dataset, $service->parseData($targetFilePath), $targetDir
                );

                $processedCount++;
                $progressBar->setMessage(
                    "Successfully exported <info>{$dataset}</info>."
                );
            } catch (Exception $e) {
                $failureCount++;
                $progressBar->setMessage(
                    "Failed to process ".
                    "<error>{$dataset}.txt</error>. Reason: {$e->getMessage()}"
                );
            }

            $progressBar->advance();
        }

        $progressBar->finish();
        $this->line('');

        $skippedCount = (
            $totalDatasets - $processedCount - $failureCount
        );

        $this->components->task('Processing Complete', fn () => true);

        if ($processedCount > 0) {
            $this->components->info(
                "Successfully processed and exported ".
                "<info>{$processedCount}</info> dataset(s)."
            );
        }

        if ($skippedCount > 0) {
            $this->components->warn(
                "Skipped <comment>{$skippedCount}</comment>".
                " dataset(s) (file not found)."
            );
        }

        if ($failureCount > 0) {
            $this->components->error(
                "Failed to process <error>{$failureCount}</error> dataset(s)."
            );

            return self::FAILURE;
        }

        $this->components->info("Data processing pipeline executed successfully.");

        return self::SUCCESS;
    }
}