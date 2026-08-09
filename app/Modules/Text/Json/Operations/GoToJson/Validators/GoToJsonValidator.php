<?php

namespace App\Modules\Text\Json\Operations\GoToJson\Validators;

class GoToJsonValidator
{
    public function validate(string $content): array
    {
        if (trim($content) === '') {
            return ['Go code cannot be empty.'];
        }

        return [];
    }
}