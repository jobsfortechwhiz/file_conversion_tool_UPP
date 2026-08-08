<?php

namespace App\Modules\Text\Json\Operations\BsonToJson\Validators;

class BsonToJsonValidator
{
    public function validate(string $content): array
    {
        $content = trim($content);

        if ($content === '') {
            return [
                'valid' => false,
                'errors' => [
                    'BSON content is empty.'
                ]
            ];
        }

        if (strlen($content) < 5) {
            return [
                'valid' => false,
                'errors' => [
                    'Invalid BSON data.'
                ]
            ];
        }

        return [
            'valid' => true,
            'errors' => []
        ];
    }
}