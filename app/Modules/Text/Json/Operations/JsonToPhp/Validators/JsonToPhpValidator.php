<?php

namespace App\Modules\Text\Json\Operations\JsonToPhp\Validators;

class JsonToPhpValidator
{
    public function validate(string $content): array
    {
        $errors = [];

        if (trim($content) === '') {
            $errors[] = 'JSON cannot be empty.';
            return $errors;
        }

        json_decode($content);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $errors[] = 'Invalid JSON: ' . json_last_error_msg();
        }

        return $errors;
    }
}