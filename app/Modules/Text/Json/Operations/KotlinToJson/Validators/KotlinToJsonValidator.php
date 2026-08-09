<?php

namespace App\Modules\Text\Json\Operations\KotlinToJson\Validators;

class KotlinToJsonValidator
{
    public function validate(string $content): array
    {
        if (trim($content) === '') {
            return ['Kotlin cannot be empty.'];
        }

        return [];
    }
}