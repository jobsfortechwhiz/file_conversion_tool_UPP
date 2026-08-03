<?php

namespace App\Modules\Text\Json\Operations\PropertiesToJson\Validators;

class PropertiesToJsonValidator
{
    public function validate(string $content): array
    {
        $errors = [];

        if (trim($content) == '') {

            $errors[] = 'Properties content cannot be empty.';

            return $errors;

        }

        if (!str_contains($content, '=')) {

            $errors[] = 'Invalid properties format.';

        }

        return $errors;
    }
}