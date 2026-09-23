<?php

namespace App\Modules\Text\Json\Operations\Unescape;

use App\Modules\Text\Json\Operations\Unescape\DTO\JsonUnescapeRequest;
use App\Modules\Text\Json\Operations\Unescape\DTO\JsonUnescapeResult;
use App\Modules\Text\Json\Operations\Unescape\Validators\JsonUnescapeValidator;

class JsonUnescapeOperation
{
    private JsonUnescapeValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonUnescapeValidator();
    }


    public function execute(
        JsonUnescapeRequest $request
    ): JsonUnescapeResult {

        $content =
            trim($request->content);


        /*
        ============================================
        EMPTY INPUT
        ============================================
        */

        if ($content === '') {

            return new JsonUnescapeResult(
                success: false,
                unescapedContent: '',
                errors: [
                    'JSON content cannot be empty.'
                ]
            );
        }


        /*
        ============================================
        CASE 1
        NORMAL JSON
        ============================================
        */

        $decoded =
            json_decode(
                $content,
                true
            );


        if (
            json_last_error() === JSON_ERROR_NONE
        ) {

            /*
             * If the input itself is a JSON string
             * containing JSON, decode it one more time.
             *
             * Example:
             *
             * "{\"name\":\"Alice\"}"
             *
             * becomes:
             *
             * {"name":"Alice"}
             */

            if (is_string($decoded)) {

                $innerJson =
                    trim($decoded);

                $innerDecoded =
                    json_decode(
                        $innerJson,
                        true
                    );

                if (
                    json_last_error() === JSON_ERROR_NONE
                ) {

                    return new JsonUnescapeResult(
                        success: true,
                        unescapedContent:
                            $this->prettyPrint(
                                $innerDecoded
                            ),
                        errors: []
                    );
                }
            }


            /*
             * Already valid JSON.
             */

            return new JsonUnescapeResult(
                success: true,
                unescapedContent:
                    $this->prettyPrint(
                        $decoded
                    ),
                errors: []
            );
        }


        /*
        ============================================
        CASE 2
        ESCAPED JSON
        ============================================
        */

        $unescaped =
            stripslashes($content);


        /*
        Validate the unescaped content.
        */

        $decoded =
            json_decode(
                $unescaped,
                true
            );


        if (
            json_last_error() !== JSON_ERROR_NONE
        ) {

            return new JsonUnescapeResult(
                success: false,
                unescapedContent: '',
                errors: [
                    json_last_error_msg()
                ]
            );
        }


        /*
        ============================================
        SUCCESS
        ============================================
        */

        return new JsonUnescapeResult(
            success: true,
            unescapedContent:
                $this->prettyPrint(
                    $decoded
                ),
            errors: []
        );
    }


    /*
    ============================================
    PRETTY PRINT JSON
    ============================================
    */

    private function prettyPrint(
        mixed $data
    ): string {

        $json =
            json_encode(
                $data,
                JSON_PRETTY_PRINT |
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES
            );


        if ($json === false) {

            return '';
        }


        return $json;
    }
}

