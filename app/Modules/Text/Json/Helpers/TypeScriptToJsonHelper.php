<?php

namespace App\Modules\Text\Json\Helpers;

class TypeScriptToJsonHelper
{
    public function convert(string $content): string
    {
        $object = $this->extractObject($content);

        /*
         * Remove TypeScript type assertions.
         */
        $json = preg_replace(
            '/\s+as\s+[A-Za-z_$][A-Za-z0-9_$<>\[\]|]*/',
            '',
            $object
        );

        /*
         * Convert single quoted strings.
         */
        $json = preg_replace_callback(
            "/'([^'\\\\]*(?:\\\\.[^'\\\\]*)*)'/s",
            function ($match) {

                return '"' .
                    str_replace(
                        '"',
                        '\\"',
                        $match[1]
                    ) .
                    '"';
            },
            $json
        );

        /*
         * Quote unquoted object keys.
         */
        $json = preg_replace(
            '/([{,]\s*)([A-Za-z_$][A-Za-z0-9_$]*)\s*:/',
            '$1"$2":',
            $json
        );

        /*
         * Remove trailing commas.
         */
        $json = preg_replace(
            '/,\s*([}\]])/',
            '$1',
            $json
        );

        $data = json_decode(
            $json,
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

    public function extractObject(string $content): string
    {
        $content = trim($content);

        /*
         * IMPORTANT:
         *
         * Find the actual assignment:
         *
         * const data: Data = {
         *
         * rather than the interface:
         *
         * interface Data {
         */
        if (
            preg_match(
                '/(?:const|let|var)\s+[A-Za-z_$][A-Za-z0-9_$]*'
                . '(?:\s*:\s*[A-Za-z_$][A-Za-z0-9_$<>\[\]|]*)?'
                . '\s*=\s*/',
                $content,
                $match,
                PREG_OFFSET_CAPTURE
            )
        ) {

            $assignmentEnd =
                $match[0][1] +
                strlen($match[0][0]);

            $start = strpos(
                $content,
                '{',
                $assignmentEnd
            );

            if ($start === false) {
                throw new \InvalidArgumentException(
                    'No TypeScript object found after assignment.'
                );
            }

        } else {

            /*
             * Also allow a direct object:
             *
             * {
             *     ...
             * }
             */
            $start = strpos(
                $content,
                '{'
            );

            if ($start === false) {
                throw new \InvalidArgumentException(
                    'No TypeScript object assignment found.'
                );
            }
        }

        $depth = 0;
        $length = strlen($content);

        $inSingleQuote = false;
        $inDoubleQuote = false;
        $escaped = false;

        for (
            $i = $start;
            $i < $length;
            $i++
        ) {

            $char = $content[$i];

            /*
             * Handle quoted strings so braces inside
             * strings don't affect nesting.
             */
            if ($escaped) {
                $escaped = false;
                continue;
            }

            if (
                $char === '\\' &&
                ($inSingleQuote || $inDoubleQuote)
            ) {
                $escaped = true;
                continue;
            }

            if ($char === "'" && !$inDoubleQuote) {
                $inSingleQuote = !$inSingleQuote;
                continue;
            }

            if ($char === '"' && !$inSingleQuote) {
                $inDoubleQuote = !$inDoubleQuote;
                continue;
            }

            if (
                $inSingleQuote ||
                $inDoubleQuote
            ) {
                continue;
            }

            if ($char === '{') {
                $depth++;
            }

            elseif ($char === '}') {

                $depth--;

                if ($depth === 0) {

                    return substr(
                        $content,
                        $start,
                        $i - $start + 1
                    );
                }
            }
        }

        throw new \InvalidArgumentException(
            'Incomplete TypeScript object.'
        );
    }
}