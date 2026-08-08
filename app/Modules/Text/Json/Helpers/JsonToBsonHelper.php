<?php

namespace App\Modules\Text\Json\Operations\JsonToBson\Helpers;

use MongoDB\BSON\Document;

class JsonToBsonHelper
{
    /**
     * Convert JSON text to BSON binary.
     */
    public function convert(string $json): string
    {
        $json = trim($json);

        if ($json === '') {
            throw new \InvalidArgumentException(
                'JSON content cannot be empty.'
            );
        }

        try {

            $data = json_decode(
                $json,
                true,
                512,
                JSON_THROW_ON_ERROR
            );

        } catch (\JsonException $e) {

            throw new \InvalidArgumentException(
                'Invalid JSON: ' . $e->getMessage()
            );
        }

        /*
         * BSON top level must be a document/object.
         *
         * If JSON root is an array, preserve it inside
         * a "data" property.
         */
        if (!is_array($data)) {

            throw new \InvalidArgumentException(
                'JSON root must be an object or array.'
            );
        }

        if (!$this->isAssociative($data)) {

            $data = [
                'data' => $data
            ];
        }

        /*
         * IMPORTANT:
         * toBSON() returns the actual BSON binary.
         */
        return Document::fromPHP($data)->toBSON();
    }

    private function isAssociative(array $array): bool
    {
        if ($array === []) {
            return false;
        }

        return array_keys($array)
            !==
            range(
                0,
                count($array) - 1
            );
    }
}