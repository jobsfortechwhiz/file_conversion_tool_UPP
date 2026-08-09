<?php

namespace App\Modules\Text\Json\Operations\PhpToJson\Validators;

class PhpToJsonValidator
{
    public function validate(string $content): array
    {
        if (trim($content) === '') {
            return ['PHP cannot be empty.'];
        }

        return [];
    }
}