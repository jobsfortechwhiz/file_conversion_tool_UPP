<?php

namespace App\Modules\Text\Json\Operations\Unescape\Validators;

class JsonUnescapeValidator
{
    /**
     * Validate JSON before Unescapeting.
     *
     * @return string[]
     */
    public function validate(string $content): array
    {
        $errors = [];

        if (trim($content) === '') {
            $errors[] = 'JSON content cannot be empty.';
            return $errors;
        }

        json_decode($content);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $errors[] = json_last_error_msg();
        }

        return $errors;
    }
}