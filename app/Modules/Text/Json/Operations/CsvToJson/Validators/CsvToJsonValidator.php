<?php

namespace App\Modules\Text\Json\Operations\CsvToJson\Validators;

class CsvToJsonValidator
{
    public function validate(string $content): array
    {
        $errors = [];

        $content = trim($content);

        if ($content === '') {

            $errors[] = 'CSV content cannot be empty.';

            return $errors;
        }

        $lines = preg_split("/\r\n|\n|\r/", $content);

       if (count($lines) < 2) {

    throw new \RuntimeException(
        'CSV must contain at least one data row.'
    );

}

        $headers = str_getcsv($lines[0]);

        if (empty($headers)) {

            $errors[] = 'CSV header is missing.';
        }

        return $errors;
    }
}