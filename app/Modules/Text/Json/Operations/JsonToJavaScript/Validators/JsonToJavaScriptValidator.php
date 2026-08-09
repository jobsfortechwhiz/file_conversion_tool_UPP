<?php

namespace App\Modules\Text\Json\Operations\JsonToJavaScript\Validators;

class JsonToJavaScriptValidator
{
    public function validate(string $content): array
    {
        $content = trim($content);

        if ($content === '') {
            return [
                'valid' => false,
                'errors' => ['JSON content cannot be empty.']
            ];
        }

        json_decode($content);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'valid' => false,
                'errors' => [
                    json_last_error_msg()
                ]
            ];
        }

        return [
            'valid' => true,
            'errors' => []
        ];
    }
}