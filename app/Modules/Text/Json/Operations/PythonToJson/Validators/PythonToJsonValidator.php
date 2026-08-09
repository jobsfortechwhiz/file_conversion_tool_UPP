<?php

namespace App\Modules\Text\Json\Operations\PythonToJson\Validators;

class PythonToJsonValidator
{
    public function validate(string $content): array
    {
        $content = trim($content);

        if ($content === '') {
            return [
                'valid' => false,
                'errors' => [
                    'Python content cannot be empty.'
                ]
            ];
        }

        return [
            'valid' => true,
            'errors' => []
        ];
    }
}