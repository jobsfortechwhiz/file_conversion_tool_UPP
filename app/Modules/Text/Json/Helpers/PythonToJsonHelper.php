<?php

namespace App\Modules\Text\Json\Helpers;

class PythonToJsonHelper
{
    public function convert(string $python): string
    {
        $python = trim($python);

        if ($python === '') {
            throw new \InvalidArgumentException(
                'Python content cannot be empty.'
            );
        }

        /*
         * Expect Python data such as:
         *
         * data = {
         *     'id': 101,
         *     'name': 'Jane Doe',
         *     'active': True,
         *     'phone': None
         * }
         */

        if (preg_match('/^\s*(?:data\s*=\s*)?(.+)$/s', $python, $matches)) {
            $python = trim($matches[1]);
        }

        /*
         * Python literals -> JSON-compatible representation.
         */
        $python = preg_replace('/\bTrue\b/', 'true', $python);
        $python = preg_replace('/\bFalse\b/', 'false', $python);
        $python = preg_replace('/\bNone\b/', 'null', $python);

        /*
         * Convert Python single-quoted strings to JSON strings.
         * This handles the normal dictionary/list output generated
         * by our JSON -> Python converter.
         */
        $python = $this->convertStrings($python);

        /*
         * Python allows trailing commas.
         */
        $python = preg_replace('/,\s*([}\]])/', '$1', $python);

        /*
         * Python dictionary keys are normally quoted by our generator.
         * JSON requires double quotes.
         */
        $python = trim($python);

        $data = json_decode(
            $python,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return json_encode(
            $data,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
        );
    }

    private function convertStrings(string $value): string
    {
        return preg_replace_callback(
            "/'((?:\\\\.|[^'\\\\])*)'/s",
            function ($match) {

                $content = $match[1];

                $content = str_replace(
                    ['\\"', "\\'"],
                    ['"', "'"],
                    $content
                );

                return json_encode(
                    $content,
                    JSON_UNESCAPED_UNICODE |
                    JSON_UNESCAPED_SLASHES
                );
            },
            $value
        );
    }
}