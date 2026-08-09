<?php

namespace App\Modules\Text\Json\Operations\CPlusPlusToJson\Validators;

class CPlusPlusToJsonValidator
{
    public function validate(string $content): array
    {
        if (trim($content) === '') {
            return ['C++ cannot be empty.'];
        }

        return [];
    }
}