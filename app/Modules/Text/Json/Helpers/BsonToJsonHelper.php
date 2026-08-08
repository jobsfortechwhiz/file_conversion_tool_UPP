<?php

namespace App\Modules\Text\Json\Helpers;

use MongoDB\BSON\Document;

class BsonToJsonHelper
{
    public function convert(string $bson): string
    {
        if ($bson === '') {
            throw new \InvalidArgumentException(
                'BSON content cannot be empty.'
            );
        }

        try {

            $document = Document::fromBSON($bson);

        } catch (\Throwable $e) {

            throw new \InvalidArgumentException(
                'Invalid BSON: ' . $e->getMessage()
            );
        }

        return $document->toRelaxedExtendedJSON();
    }
}