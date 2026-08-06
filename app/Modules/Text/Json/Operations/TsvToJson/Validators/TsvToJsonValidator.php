<?php

namespace App\Modules\Text\Json\Operations\TsvToJson\Validators;

class TsvToJsonValidator
{
    public function validate(string $content): array
    {
        $errors = [];

        $content = trim($content);

        if ($content === '') {

            $errors[] = 'Tsv content cannot be empty.';

            return $errors;
        }

        $lines = preg_split("/\r\n|\n|\r/", $content);

       if (count($lines) < 2) {

    throw new \RuntimeException(
        'Tsv must contain at least one data row.'
    );

}

        $headers = str_getTsv($lines[0]);

        if (empty($headers)) {

            $errors[] = 'Tsv header is missing.';
        }

        return $errors;
    }
}