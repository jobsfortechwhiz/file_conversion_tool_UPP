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

       // $headers = str_getcsv(array_shift($lines));
$headers = array_map('trim', str_getcsv(array_shift($lines)));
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

           // $values = str_getcsv($line);
            $values = array_map('trim', str_getcsv($line));

            while (count($values) < count($headers)) {

    $values[] = '';

}

            $row = [];

            foreach ($headers as $index => $header) {

               $row[$header] =

    $this->castValue(

        $values[$index] ?? ''

    );

            }

            $result[] = $row;

        }

        return $result;
    }

    private function castValue(string $value): mixed
{
    $value = trim($value);

    if ($value === '') {

        return '';

    }

    if (is_numeric($value)) {

        return str_contains($value, '.')

            ? (float)$value

            : (int)$value;

    }

    if (strcasecmp($value, 'true') === 0) {

        return true;

    }

    if (strcasecmp($value, 'false') === 0) {

        return false;

    }

    if (strcasecmp($value, 'null') === 0) {

        return null;

    }

    if (

        str_starts_with($value, '[')

        ||

        str_starts_with($value, '{')

    ) {

        $decoded = json_decode($value, true);

        if (json_last_error() === JSON_ERROR_NONE) {

            return $decoded;

        }

    }

    return $value;
}
}