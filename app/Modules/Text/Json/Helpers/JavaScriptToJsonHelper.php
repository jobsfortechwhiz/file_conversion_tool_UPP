<?php

namespace App\Modules\Text\Json\Helpers;

class JavaScriptToJsonHelper
{
    public function convert(string $javascript): string
    {
        $javascript = trim($javascript);

        if ($javascript === '') {
            throw new \InvalidArgumentException(
                'JavaScript content cannot be empty.'
            );
        }

        /*
         * Remove common JavaScript variable declarations.
         *
         * Example:
         *
         * const data = {
         *     "id": 101
         * };
         *
         * becomes:
         *
         * {
         *     "id": 101
         * }
         */
        $javascript = preg_replace(
            '/^\s*(const|let|var)\s+\w+\s*=\s*/',
            '',
            $javascript
        );

        /*
         * Remove trailing semicolon.
         */
        $javascript = trim($javascript);

        if (str_ends_with($javascript, ';')) {
            $javascript = substr(
                $javascript,
                0,
                -1
            );
        }

        $javascript = trim($javascript);

        /*
         * Convert JavaScript literals to JSON.
         */
        $javascript = preg_replace(
            '/\btrue\b/',
            'true',
            $javascript
        );

        $javascript = preg_replace(
            '/\bfalse\b/',
            'false',
            $javascript
        );

        $javascript = preg_replace(
            '/\bnull\b/',
            'null',
            $javascript
        );

        /*
         * Convert single quoted strings to
         * JSON double quoted strings.
         *
         * Example:
         * 'Jane Doe'
         *
         * becomes:
         * "Jane Doe"
         */
        $javascript = preg_replace_callback(
            "/'([^'\\\\]*(?:\\\\.[^'\\\\]*)*)'/",
            function ($matches) {
                return '"' .
                    addcslashes(
                        stripslashes($matches[1]),
                        '"\\'
                    ) .
                    '"';
            },
            $javascript
        );

        /*
         * Quote unquoted object keys.
         *
         * Example:
         *
         * {
         *     id: 101,
         *     name: "Jane"
         * }
         *
         * becomes:
         *
         * {
         *     "id": 101,
         *     "name": "Jane"
         * }
         */
        $javascript = preg_replace(
            '/([{,]\s*)([A-Za-z_$][A-Za-z0-9_$]*)\s*:/',
            '$1"$2":',
            $javascript
        );

        /*
         * Decode JSON.
         */
        $data = json_decode(
            $javascript,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return json_encode(
            $data,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_SLASHES |
            JSON_UNESCAPED_UNICODE
        );
    }
}