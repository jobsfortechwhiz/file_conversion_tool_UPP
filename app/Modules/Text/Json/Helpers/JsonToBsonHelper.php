<?php

namespace App\Modules\Text\Json\Helpers;

use MongoDB\BSON\Document;

class JsonToBsonHelper
{
    public function convert(string $json): string
    {
        $json = trim($json);

        if ($json === '') {
            throw new \InvalidArgumentException(
                'JSON content cannot be empty.'
            );
        }

        $data = json_decode(
            $json,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!is_array($data)) {
            throw new \InvalidArgumentException(
                'JSON root must be an object or array.'
            );
        }

        /*
         * BSON represents a document.
         *
         * If JSON root is an array,
         * wrap it inside "data".
         */
        if (!$this->isAssociative($data)) {

            $data = [
                'data' => $data
            ];
        }

        /*
         * PHP array -> BSON Document
         */
        $document = Document::fromPHP($data);

        /*
         * Document::__toString() returns
         * the BSON binary representation.
         */
        return (string) $document;
    }

    private function isAssociative(array $array): bool
    {
        if ($array === []) {
            return false;
        }

        return array_keys($array) !==
            range(0, count($array) - 1);
    }
}