<?php

namespace App\Modules\Text\Json\Operations\CsvToSql\Validators;

class CsvToSqlValidator
{
    public function validate(string $content): array
    {
        $errors = [];

        if (trim($content) === '') {

            $errors[] =
                'CSV content cannot be empty.';

            return $errors;
        }

        $lines = preg_split(
            '/\r\n|\r|\n/',
            trim($content)
        );

        if (count($lines) < 2) {

            $errors[] =
                'CSV must contain a header and at least one data row.';
        }

        return $errors;
    }
}