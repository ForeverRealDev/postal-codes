<?php

namespace App\Commands;

use Illuminate\Support\Str;
use App\Commands\CheckDiskSpaceCommand;
use App\Commands\ExtractZipcodesCommand;
use App\Commands\CleanupZipcodesCommand;
use App\Commands\ProcessZipcodesCommand;
use App\Commands\DownloadZipcodesCommand;
use LaravelZero\Framework\Commands\Command;

/**
 * Console command that orchestrates the entire zipcode data pipeline.
 *
 * This command executes a sequence of sub-commands (download, extract, process, cleanup)
 * to manage the full data lifecycle from fetching raw data to producing final structured exports.
 *
 * @package App\Commands
 */
class PipelineCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'zipcodes:pipeline
        {--source-dir=storage/app/data : The directory where source files are stored.}
        {--target-dir=data : The directory where output files are stored.}
    ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Runs the full data pipeline: download, extract, process, and cleanup.';

    /**
     * Executes the console command, running the full sequence of sub-commands.
     *
     * The process follows these steps:
     * 1. Download: Fetches raw ZIP archives into the source directory.
     * 2. Extract: Unzips the archives, preparing the raw text files.
     * 3. Process: Reads the raw text files, processes the data, and writes structured output to the target directory.
     * 4. Cleanup: Deletes temporary extracted files from the source directory.
     *
     * The pipeline will stop execution immediately if any sub-command fails (indicated by a non-zero exit code).
     *
     * @return int 
     */
    public function handle(): int
    {
        $sourceDir = $this->option('source-dir');
        $targetDir = $this->option('target-dir');

        $this->info("--- Starting Zipcode Data Pipeline ---");
        $this->newLine();

        $this->info("Source directory: <comment>{$sourceDir}</comment>");
        $this->info("Target directory: <comment>{$targetDir}</comment>");

        $step = 0;

        // Define the pipeline steps and their required arguments
        foreach($steps = [
            CheckDiskSpaceCommand::class => [
                '--required-gb' => 2,
                '--source-dir' => $sourceDir,
                '--target-dir' => $targetDir,
            ],
            DownloadZipcodesCommand::class => [
                '--source-dir' => $sourceDir, 
            ],
            ExtractZipcodesCommand::class  => [
                '--source-dir' => $sourceDir, 
            ],
            ProcessZipcodesCommand::class  => [
                '--source-dir' => $sourceDir, 
                '--target-dir' => $targetDir,
            ],
            CleanupZipcodesCommand::class  => [
                '--keep-output' => true,
                '--source-dir' => $sourceDir, 
                '--target-dir' => $targetDir,
            ],
        ] as $command => $arguments) {
            $this->newLine();

            $className = Str::replace(
                "Command", "",
                Str::afterLast($command, '\\')
            );

            // Display current step progress
            $this->comment(Str::replace([
                '{STEP}', '{STEPS}'
            ], [
                ++$step, count($steps)
            ],
                "Step {STEP}/{STEPS}: ".
                "Executing <info>{$className} Command</info>..."
            ));

            // Execute the sub-command and check the return code
            if (self::SUCCESS !== 
                $this->call($command, $arguments)
            ) {
                $this->error(
                    "--- Pipeline Failed during {$className} Step ---"
                );

                return self::FAILURE;
            }
        }

        $this->newLine()->info("--- Pipeline Completed Successfully! ---");

        return self::SUCCESS;
    }
}