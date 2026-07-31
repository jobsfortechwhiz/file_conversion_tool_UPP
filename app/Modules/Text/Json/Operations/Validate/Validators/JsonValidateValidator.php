<?php

namespace App\Modules\Text\Json\Operations\Validate\Validators;

class JsonValidateValidator
{
    public function validate(string $content): array
    {
        json_decode($content);

        if (json_last_error() !== JSON_ERROR_NONE) {

            return [
                json_last_error_msg()
            ];

        }

        return [];
    }
}