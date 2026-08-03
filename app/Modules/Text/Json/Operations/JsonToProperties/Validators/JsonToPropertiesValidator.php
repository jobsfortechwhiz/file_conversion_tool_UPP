<?php

namespace App\Modules\Text\Json\Operations\JsonToProperties\Validators;

class JsonToPropertiesValidator
{
    public function validate(string $content): array
    {
        $errors = [];

        if (trim($content) == '') {

            $errors[] = 'JSON cannot be empty.';

            return $errors;

        }

        json_decode($content, true);

        if (json_last_error() != JSON_ERROR_NONE) {

            $errors[] = json_last_error_msg();

        }

        return $errors;
    }
}