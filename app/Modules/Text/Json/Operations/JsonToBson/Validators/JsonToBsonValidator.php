<?php

namespace App\Modules\Text\Json\Operations\JsonToBson\Validators;

class JsonToBsonValidator
{
    public function validate(string $content): array
    {
        $content = trim($content);

        if ($content === '') {

            return [
                'valid' => false,
                'errors' => [
                    'JSON content is empty.'
                ]
            ];
        }

        json_decode(
            $content,
            true
        );

        if (
            json_last_error()
            !== JSON_ERROR_NONE
        ) {

            return [
                'valid' => false,
                'errors' => [
                    'Invalid JSON: '
                    . json_last_error_msg()
                ]
            ];
        }

        return [
            'valid' => true,
            'errors' => []
        ];
    }
}