<?php

namespace App\Modules\Text\Json\Operations\CSharpToJson\Validators;

class CSharpToJsonValidator
{
    public function validate(string $content): array
    {
        if (trim($content) === '') {

            return [
                'valid' => false,
                'errors' => [
                    'C# content cannot be empty.'
                ]
            ];
        }

        return [
            'valid' => true,
            'errors' => []
        ];
    }
}