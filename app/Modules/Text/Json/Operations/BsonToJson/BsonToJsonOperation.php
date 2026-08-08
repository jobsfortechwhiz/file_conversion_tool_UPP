<?php

namespace App\Modules\Text\Json\Operations\BsonToJson;

use App\Modules\Text\Json\Operations\BsonToJson\DTO\BsonToJsonRequest;
use App\Modules\Text\Json\Operations\BsonToJson\Validators\BsonToJsonValidator;
use MongoDB\BSON\Document;

class BsonToJsonOperation
{
    public function __construct(
        private BsonToJsonValidator $validator
    ) {
    }

    public function execute(
        BsonToJsonRequest $request
    ): string {

        $validation = $this->validator->validate(
            $request->content
        );

        if (!$validation['valid']) {

            throw new \InvalidArgumentException(
                implode("\n", $validation['errors'])
            );
        }

        $binary = $request->content;

        $length = strlen($binary);

        $offset = 0;

        $documents = [];

        while ($offset < $length) {

            /*
             * Every BSON document begins with
             * a 4-byte little-endian int containing
             * the total document length.
             */

            if ($length - $offset < 4) {

                throw new \InvalidArgumentException(
                    'Invalid BSON: incomplete document length.'
                );
            }

            $lengthBytes = substr(
                $binary,
                $offset,
                4
            );

            $unpacked = unpack(
                'Vlength',
                $lengthBytes
            );

            $documentLength = $unpacked['length'];

            /*
             * BSON document must be at least
             * 5 bytes long.
             */

            if ($documentLength < 5) {

                throw new \InvalidArgumentException(
                    'Invalid BSON document length.'
                );
            }

            /*
             * Make sure the complete document
             * exists in the input.
             */

            if (
                $offset + $documentLength
                > $length
            ) {

                throw new \InvalidArgumentException(
                    'Invalid BSON: incomplete document.'
                );
            }

            $documentBinary = substr(
                $binary,
                $offset,
                $documentLength
            );

            try {

                $document =
                    Document::fromBSON(
                        $documentBinary
                    );

                /*
                 * Relaxed Extended JSON preserves
                 * BSON-specific types such as ObjectId
                 * and dates safely.
                 */

                $json =
                    $document
                        ->toRelaxedExtendedJSON();

                $decoded =
                    json_decode(
                        $json,
                        true
                    );

                if (
                    json_last_error()
                    !== JSON_ERROR_NONE
                ) {

                    throw new \InvalidArgumentException(
                        'Unable to decode BSON document.'
                    );
                }

                $documents[] = $decoded;

            } catch (\Throwable $e) {

                throw new \InvalidArgumentException(
                    'Invalid BSON document: '
                    . $e->getMessage()
                );
            }

            $offset += $documentLength;
        }

        /*
         * One BSON document → JSON object
         *
         * Multiple BSON documents → JSON array
         */

        if (count($documents) === 1) {

            return json_encode(
                $documents[0],
                JSON_PRETTY_PRINT
                |
                JSON_UNESCAPED_UNICODE
                |
                JSON_UNESCAPED_SLASHES
            );
        }

        return json_encode(
            $documents,
            JSON_PRETTY_PRINT
            |
            JSON_UNESCAPED_UNICODE
            |
            JSON_UNESCAPED_SLASHES
        );
    }
}