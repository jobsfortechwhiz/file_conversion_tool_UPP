<?php

namespace App\Modules\Text\Json\Operations\TypeScriptToJson\Validators;

class TypeScriptToJsonValidator
{
    public function validate(string $content): array
    {
        $content = trim($content);

        if ($content === '') {
            return [
                'valid' => false,
                'errors' => [
                    'TypeScript content cannot be empty.'
                ]
            ];
        }

        return [
            'valid' => true,
            'errors' => []
        ];
    }
}