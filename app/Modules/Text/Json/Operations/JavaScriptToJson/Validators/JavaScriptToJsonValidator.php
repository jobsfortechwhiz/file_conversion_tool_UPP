<?php

namespace App\Modules\Text\Json\Operations\JavaScriptToJson\Validators;

class JavaScriptToJsonValidator
{
    public function validate(string $content): array
    {
        $content = trim($content);

        if ($content === '') {
            return [
                'valid' => false,
                'errors' => [
                    'JavaScript content cannot be empty.'
                ]
            ];
        }

        return [
            'valid' => true,
            'errors' => []
        ];
    }
}