<?php
//namespace App\Modules\Text\Json\Operations\CsvToJson\Helpers;
namespace App\Modules\Text\Json\Helpers;

class CsvToJsonHelper
{
    public function convert(string $csv): array
    {
        $csv = trim($csv);

        if ($csv === '') {

            return [];

        }

        $lines = preg_split("/\r\n|\n|\r/", $csv);

        if (count($lines) < 2) {

            return [];

        }

        /*
        ----------------------
        Read Header
        ----------------------
        */

        $headers = str_getcsv(array_shift($lines));

        $result = [];

        /*
        ----------------------
        Read Data
        ----------------------
        */

        foreach ($lines as $line) {

            if (trim($line) === '') {

                continue;

            }

            $values = str_getcsv($line);

            $row = [];

            foreach ($headers as $index => $header) {

                $row[$header] =

                    $values[$index]

                    ??

                    '';

            }

            $result[] = $row;

        }

        return $result;
    }
}