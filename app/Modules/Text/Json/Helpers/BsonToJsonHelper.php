<?php

namespace App\Modules\Text\Json\Helpers;

use MongoDB\BSON\Document;
use MongoDB\BSON\fromPHP;
use MongoDB\BSON\toPHP;


class BsonToJsonHelper
{
    /**
     * Convert BSON binary/string content to JSON.
     */
    public function convert(string $bson): string
    {
        if (trim($bson) === '') {
            return '[]';
        }

        /*
         * BSON documents can be decoded directly from binary BSON.
         */
        $document = Document::fromBSON($bson);

        $data = $document->toPHP();

        return json_encode(
            $this->normalize($data),
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
        );
    }

    /**
     * Convert MongoDB BSON types into JSON-friendly PHP values.
     */
    private function normalize(mixed $value): mixed
    {
        if (is_array($value)) {

            $result = [];

            foreach ($value as $key => $item) {
                $result[$key] = $this->normalize($item);
            }

            return $result;
        }

        if ($value instanceof \MongoDB\BSON\Document) {
            return $this->normalize($value->toPHP());
        }

        if ($value instanceof \MongoDB\Model\BSONDocument) {
            return $this->normalize($value->getArrayCopy());
        }

        if ($value instanceof \MongoDB\Model\BSONArray) {
            return $this->normalize($value->getArrayCopy());
        }

        /*
         * MongoDB BSON types such as ObjectId, UTCDateTime,
         * Decimal128 etc. have JSON representations.
         */
        if ($value instanceof \MongoDB\BSON\ObjectId) {
            return [
                '$oid' => (string) $value
            ];
        }

        if ($value instanceof \MongoDB\BSON\UTCDateTime) {
            return [
                '$date' => $value->toDateTime()->format(
                    'Y-m-d\TH:i:s.v\Z'
                )
            ];
        }

        if ($value instanceof \MongoDB\BSON\Decimal128) {
            return [
                '$numberDecimal' => (string) $value
            ];
        }

        if ($value instanceof \MongoDB\BSON\Int64) {
            return [
                '$numberLong' => (string) $value
            ];
        }

        if ($value instanceof \MongoDB\BSON\Binary) {
            return [
                '$binary' => [
                    'base64' => base64_encode($value->getData()),
                    'subType' => sprintf(
                        '%02x',
                        $value->getType()
                    )
                ]
            ];
        }

        return $value;
    }
}