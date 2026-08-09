<?php

namespace App\Modules\Text\Json\Operations\JsonToKotlin\Validators;

class JsonToKotlinValidator
{
    public function validate(string $content): array
    {
        if (trim($content) === '') {
            return ['JSON cannot be empty.'];
        }

        json_decode($content);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'Invalid JSON: ' .
                json_last_error_msg()
            ];
        }

        return [];
    }
}