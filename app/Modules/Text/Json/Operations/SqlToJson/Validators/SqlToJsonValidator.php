<?php

namespace App\Modules\Text\Json\Operations\SqlToJson\Validators;

class SqlToJsonValidator
{
    public function validate(string $content): array
    {
        $errors = [];

        if (trim($content) === '') {

            $errors[] = 'SQL cannot be empty.';

            return $errors;

        }

        if (!preg_match('/INSERT\s+INTO/i', $content)) {

            $errors[] = 'Only INSERT statements are supported.';

        }

        return $errors;
    }
}