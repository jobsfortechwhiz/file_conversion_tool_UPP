<?php

namespace App\Modules\Text\Json\Operations\SqlToCsv\Validators;

class SqlToCsvValidator
{
    public function validate(
        string $content
    ): array {

        $errors = [];

        if (trim($content) === '') {

            $errors[] =
                'SQL content cannot be empty.';

            return $errors;
        }

        if (
            !preg_match(
                '/INSERT\s+INTO/i',
                $content
            )
        ) {

            $errors[] =
                'SQL must contain an INSERT INTO statement.';
        }

        return $errors;
    }
}