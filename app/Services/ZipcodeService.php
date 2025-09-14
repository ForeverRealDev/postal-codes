<?php

namespace App\Services;

use \Exception;
use \XMLWriter;

use Illuminate\Support\Facades\File;

class ZipcodeService
{
    /**
     * Field names matching the geonames.org file format (tab-separated).
     * 
     * @var array<string>
     */
    protected array $fields = [
        //iso country code, 2 characters
        'country_code',
        // varchar(20)
        'zipcode',
        // varchar(180)
        'place',
        // order subdivision (state) varchar(100)
        'state',
        // order subdivision (state) varchar(20)
        'state_code',
        // order subdivision (county/province) varchar(100)
        'province',
        // order subdivision (county/province) varchar(20)
        'province_code',
        // order subdivision (community) varchar(100)
        'community',
        // order subdivision (community) varchar(20)
        'community_code',
        // estimated latitude (wgs84)
        'latitude',
        // estimated longitude (wgs84)
        'longitude',
        // accuracy of lat/lng from 1=estimated, 4=geonameid, 6=centroid of addresses or shape
        'accuracy',
    ];

    /**
     * Reads, parses, and groups the raw data from the input file.
     *
     * @param string $inputFile
     * @return array
     * @throws \Exception
     */
    public function parseData(string $inputFile): array
    {
        ini_set('memory_limit', '-1');

        if (!File::exists($inputFile)) {
            throw new Exception(
                "Input file '{$inputFile}' not found."
            );
        }

        $handle = fopen($inputFile, "r");

        if (!$handle) {
            throw new Exception(
                "Error opening input file '{$inputFile}'."
            );
        }

        $data = [];

        while (($line = fgets($handle)) !== false) {
            $attributes = explode("\t", trim($line));

            if (count($this->fields) > 0 
                && count($attributes) === count($this->fields)
            ) {
                $data[] = array_combine($this->fields, $attributes);
            }
        }

        fclose($handle);

        return $data;
    }

    /**
     * Exports the data subset for a single country into JSON, XML, and CSV files.
     *
     * @param string $countryCode
     * @param array $subset
     * @param string $outputDir
     * @return void
     */
    public function exportCountryData(
        string $countryCode, array $subset, string $outputDir
    ): void {
        $baseFilename = strtolower($countryCode);

        $jsonContent = json_encode($subset,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        File::put("{$outputDir}/{$baseFilename}.json", $jsonContent);

        $this->generateAndSaveXml($subset, $outputDir, $baseFilename);
        $this->generateAndSaveCsv($subset, $outputDir, $baseFilename);
    }

    /**
     * Generates and saves the XML content for a subset of data.
     * Optimized for speed by removing indentation and writing directly to the file.
     *
     * @param array $subset
     * @param string $outputDir
     * @param string $baseFilename
     * @return void
     */
    protected function generateAndSaveXml(
        array $subset, string $outputDir, string $baseFilename
    ): void {
        $filePath = "{$outputDir}/{$baseFilename}.xml";
        $xw = new XMLWriter();
        $xw->openURI($filePath);

        $xw->setIndent(true);
        $xw->setIndentString('  ');

        $xw->startDocument('1.0', 'UTF-8');
        $xw->startElement('zipcodes');

        foreach ($subset as $record) {
            $xw->startElement('object');

            foreach ($record as $key => $value) {
                $xw->writeElement($key, $value);
            }

            $xw->endElement();
        }

        $xw->endElement();
        $xw->endDocument();

        $xw->flush();
    }

    /**
     * Generates and saves the CSV content for a subset of data.
     *
     * @param array $subset
     * @param string $outputDir
     * @param string $baseFilename
     */
    protected function generateAndSaveCsv(
        array $subset, string $outputDir, string $baseFilename
    ): void {
        $csvHandle = fopen('php://temp', 'r+');

        fputcsv($csvHandle, $this->fields);

        foreach ($subset as $record) {
            fputcsv($csvHandle, array_values($record));
        }

        rewind($csvHandle);
        $csvContent = stream_get_contents($csvHandle);
        fclose($csvHandle);

        File::put("{$outputDir}/{$baseFilename}.csv", $csvContent);
    }

    /**
     * Exports the entire dataset into a single JSON file by **streaming the output**.
     * This avoids loading the entire JSON string into memory, which is critical
     * for handling the potentially massive 'all_zipcodes.json' file efficiently.
     *
     * @param array $dataset
     * @param string $outputDir
     * @return string
     * @throws Exception
     */
    public function exportGlobalJson(array $dataset, string $outputDir): string
    {
        $filepath = "{$outputDir}/all_zipcodes.json";

        $handle = fopen($filepath, 'w');

        if ($handle === false) {
            throw new Exception(
                "Could not open file for writing: {$filepath}"
            );
        }

        fwrite($handle, "[\n");

        $isFirst = true;
        foreach ($dataset as $record) {
            if (!$isFirst) {
                fwrite($handle, ",\n");
            }

            fwrite($handle, json_encode(
                $record, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
            ));

            $isFirst = false;
        }

        fwrite($handle, "\n]"); fclose($handle);

        return $filepath;
    }
}