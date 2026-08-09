<?php

namespace App\Modules\Text\Json\Helpers;

class CSharpToJsonHelper
{
    public function convert(string $content): string
    {
        $content = trim($content);

        if ($content === '') {
            throw new \InvalidArgumentException(
                'C# content cannot be empty.'
            );
        }

        /*
         * Find:
         *
         * var data = new Data
         * {
         *     ...
         * };
         */
        $objectStart = $this->findRootObjectStart($content);

        if ($objectStart === false) {
            throw new \InvalidArgumentException(
                'No C# object initializer found.'
            );
        }

        $objectContent =
            $this->extractBalancedBlock(
                $content,
                $objectStart
            );

        if ($objectContent === null) {
            throw new \InvalidArgumentException(
                'Incomplete C# object initializer.'
            );
        }

        $data =
            $this->parseObjectProperties(
                $objectContent
            );

        return json_encode(
            $data,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_SLASHES |
            JSON_UNESCAPED_UNICODE
        );
    }

    /*
     * ============================================================
     * FIND ROOT OBJECT
     * ============================================================
     */

    private function findRootObjectStart(
        string $content
    ): int|false {

        /*
         * Prefer:
         *
         * var data = new Data
         * {
         */
        if (
            preg_match(
                '/\bvar\s+\w+\s*=\s*new\s+[A-Za-z_]\w*(?:\s*<[^;{}]+>)?\s*\{/s',
                $content,
                $match,
                PREG_OFFSET_CAPTURE
            )
        ) {

            $matchText =
                $match[0][0];

            $offset =
                $match[0][1];

            return
                $offset +
                strrpos($matchText, '{');
        }

        /*
         * Also support:
         *
         * Data data = new Data
         * {
         */
        if (
            preg_match(
                '/\b[A-Za-z_]\w*\s+\w+\s*=\s*new\s+[A-Za-z_]\w*(?:\s*<[^;{}]+>)?\s*\{/s',
                $content,
                $match,
                PREG_OFFSET_CAPTURE
            )
        ) {

            $matchText =
                $match[0][0];

            $offset =
                $match[0][1];

            return
                $offset +
                strrpos($matchText, '{');
        }

        return false;
    }

    /*
     * ============================================================
     * EXTRACT BALANCED { ... }
     * ============================================================
     */

    private function extractBalancedBlock(
        string $content,
        int $start
    ): ?string {

        $length =
            strlen($content);

        $depth = 0;

        $inString = false;
        $escaped = false;

        for (
            $i = $start;
            $i < $length;
            $i++
        ) {

            $char =
                $content[$i];

            if ($inString) {

                if ($escaped) {

                    $escaped = false;
                    continue;
                }

                if ($char === '\\') {

                    $escaped = true;
                    continue;
                }

                if ($char === '"') {

                    $inString = false;
                }

                continue;
            }

            if ($char === '"') {

                $inString = true;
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
                        $start + 1,
                        $i - $start - 1
                    );
                }
            }
        }

        return null;
    }

    /*
     * ============================================================
     * PARSE OBJECT PROPERTIES
     * ============================================================
     */

    private function parseObjectProperties(
        string $content
    ): array {

        $properties = [];

        $parts =
            $this->splitTopLevel(
                $content,
                ','
            );

        foreach ($parts as $part) {

            $part =
                trim($part);

            if ($part === '') {
                continue;
            }

            /*
             * Find first top-level =
             */
            $equals =
                $this->findTopLevelEquals(
                    $part
                );

            if ($equals === false) {
                continue;
            }

            $key =
                trim(
                    substr(
                        $part,
                        0,
                        $equals
                    )
                );

            $value =
                trim(
                    substr(
                        $part,
                        $equals + 1
                    )
                );

            /*
             * Remove C# property syntax noise.
             */
            $key =
                trim(
                    $key,
                    " \t\n\r\"'"
                );

            if ($key === '') {
                continue;
            }

            $properties[
                $this->toCamelCase($key)
            ] =
                $this->parseValue($value);
        }

        return $properties;
    }

    /*
     * ============================================================
     * PARSE VALUE
     * ============================================================
     */

    private function parseValue(string $value): mixed
    {
        $value =
            trim($value);

        /*
         * Remove trailing comma.
         */
        $value =
            rtrim(
                $value,
                " \t\n\r,"
            );

        /*
         * STRING
         */
        if (
            strlen($value) >= 2 &&
            $value[0] === '"' &&
            $value[
                strlen($value) - 1
            ] === '"'
        ) {

            return $this->parseCSharpString(
                $value
            );
        }

        /*
         * NULL
         */
        if (
            strcasecmp(
                $value,
                'null'
            ) === 0
        ) {

            return null;
        }

        /*
         * BOOLEAN
         */
        if (
            strcasecmp(
                $value,
                'true'
            ) === 0
        ) {

            return true;
        }

        if (
            strcasecmp(
                $value,
                'false'
            ) === 0
        ) {

            return false;
        }

        /*
         * INTEGER
         */
        if (
            preg_match(
                '/^-?\d+$/',
                $value
            )
        ) {

            return (int) $value;
        }

        /*
         * FLOAT / DECIMAL
         */
        if (
            preg_match(
                '/^-?(?:\d+\.\d+|\d+[eE][+-]?\d+)$/',
                $value
            )
        ) {

            return (float) $value;
        }

        /*
         * new List<T> { ... }
         */
        if (
            preg_match(
                '/^new\s+List\s*<[^>]+>\s*(.*)$/is',
                $value,
                $match
            )
        ) {

            return $this->parseCollection(
                trim($match[1]),
                false
            );
        }

        /*
         * new Dictionary<...> { ... }
         */
        if (
            preg_match(
                '/^new\s+Dictionary\s*<.*>\s*(.*)$/is',
                $value,
                $match
            )
        ) {

            return $this->parseCollection(
                trim($match[1]),
                true
            );
        }

        /*
         * new SomeClass { ... }
         */
        if (
            preg_match(
                '/^new\s+[A-Za-z_]\w*(?:\s*<[^>]+>)?\s*(.*)$/is',
                $value,
                $match
            )
        ) {

            $initializer =
                trim($match[1]);

            if (
                str_starts_with(
                    $initializer,
                    '{'
                )
            ) {

                $inner =
                    $this->extractBalancedBlock(
                        $initializer,
                        0
                    );

                if ($inner !== null) {

                    return $this->parseObjectProperties(
                        $inner
                    );
                }
            }
        }

        /*
         * new[] { ... }
         */
        if (
            preg_match(
                '/^new\s*\[\s*\]\s*(.*)$/is',
                $value,
                $match
            )
        ) {

            return $this->parseCollection(
                trim($match[1]),
                false
            );
        }

        /*
         * Plain { ... }
         */
        if (
            str_starts_with(
                $value,
                '{'
            )
        ) {

            $inner =
                $this->extractBalancedBlock(
                    $value,
                    0
                );

            if ($inner !== null) {

                return $this->parseObjectProperties(
                    $inner
                );
            }
        }

        /*
         * Fallback.
         */
        return trim(
            $value,
            "\"' "
        );
    }

    /*
     * ============================================================
     * PARSE LIST / DICTIONARY
     * ============================================================
     */

    private function parseCollection(
        string $value,
        bool $dictionary
    ): array {

        $value =
            trim($value);

        if (
            !str_starts_with(
                $value,
                '{'
            )
        ) {

            return [];
        }

        $inner =
            $this->extractBalancedBlock(
                $value,
                0
            );

        if ($inner === null) {
            return [];
        }

        $parts =
            $this->splitTopLevel(
                $inner,
                ','
            );

        $result = [];

        foreach ($parts as $part) {

            $part =
                trim($part);

            if ($part === '') {
                continue;
            }

            /*
             * Dictionary:
             *
             * { "name", "Alex" }
             */
            if ($dictionary) {

                $pair =
                    $this->splitTopLevel(
                        trim(
                            $part,
                            "{} \t\n\r"
                        ),
                        ','
                    );

                if (count($pair) >= 2) {

                    $key =
                        $this->parseValue(
                            trim($pair[0])
                        );

                    $val =
                        $this->parseValue(
                            trim(
                                implode(
                                    ',',
                                    array_slice(
                                        $pair,
                                        1
                                    )
                                )
                            )
                        );

                    if (
                        is_string($key) ||
                        is_int($key)
                    ) {

                        $result[
                            (string) $key
                        ] = $val;
                    }
                }

                continue;
            }

            /*
             * Normal List<T>
             */
            $result[] =
                $this->parseValue(
                    $part
                );
        }

        return $result;
    }

    /*
     * ============================================================
     * TOP-LEVEL SPLITTER
     * ============================================================
     */

    private function splitTopLevel(
        string $content,
        string $delimiter
    ): array {

        $parts = [];

        $current = '';

        $braceDepth = 0;
        $parenDepth = 0;
        $bracketDepth = 0;
        $angleDepth = 0;

        $inString = false;
        $escaped = false;

        $length =
            strlen($content);

        for (
            $i = 0;
            $i < $length;
            $i++
        ) {

            $char =
                $content[$i];

            if ($inString) {

                $current .= $char;

                if ($escaped) {

                    $escaped = false;
                    continue;
                }

                if ($char === '\\') {

                    $escaped = true;
                    continue;
                }

                if ($char === '"') {

                    $inString = false;
                }

                continue;
            }

            if ($char === '"') {

                $inString = true;
                $current .= $char;
                continue;
            }

            switch ($char) {

                case '{':
                    $braceDepth++;
                    break;

                case '}':
                    $braceDepth--;
                    break;

                case '(':
                    $parenDepth++;
                    break;

                case ')':
                    $parenDepth--;
                    break;

                case '[':
                    $bracketDepth++;
                    break;

                case ']':
                    $bracketDepth--;
                    break;

                case '<':
                    $angleDepth++;
                    break;

                case '>':
                    if ($angleDepth > 0) {
                        $angleDepth--;
                    }
                    break;
            }

            if (
                $char === $delimiter &&
                $braceDepth === 0 &&
                $parenDepth === 0 &&
                $bracketDepth === 0 &&
                $angleDepth === 0
            ) {

                $parts[] =
                    trim($current);

                $current = '';

                continue;
            }

            $current .= $char;
        }

        if (trim($current) !== '') {

            $parts[] =
                trim($current);
        }

        return $parts;
    }

    /*
     * ============================================================
     * FIND TOP-LEVEL =
     * ============================================================
     */

    private function findTopLevelEquals(
        string $content
    ): int|false {

        $braceDepth = 0;
        $parenDepth = 0;
        $bracketDepth = 0;

        $inString = false;
        $escaped = false;

        $length =
            strlen($content);

        for (
            $i = 0;
            $i < $length;
            $i++
        ) {

            $char =
                $content[$i];

            if ($inString) {

                if ($escaped) {

                    $escaped = false;
                    continue;
                }

                if ($char === '\\') {

                    $escaped = true;
                    continue;
                }

                if ($char === '"') {

                    $inString = false;
                }

                continue;
            }

            if ($char === '"') {

                $inString = true;
                continue;
            }

            if ($char === '{') {
                $braceDepth++;
                continue;
            }

            if ($char === '}') {
                $braceDepth--;
                continue;
            }

            if ($char === '(') {
                $parenDepth++;
                continue;
            }

            if ($char === ')') {
                $parenDepth--;
                continue;
            }

            if ($char === '[') {
                $bracketDepth++;
                continue;
            }

            if ($char === ']') {
                $bracketDepth--;
                continue;
            }

            if (
                $char === '=' &&
                $braceDepth === 0 &&
                $parenDepth === 0 &&
                $bracketDepth === 0
            ) {

                return $i;
            }
        }

        return false;
    }

    /*
     * ============================================================
     * C# STRING
     * ============================================================
     */

    private function parseCSharpString(
        string $value
    ): string {

        /*
         * JSON decoding handles the common C#
         * escaped string syntax.
         */
        $decoded =
            json_decode(
                $value,
                true
            );

        if (
            is_string($decoded)
        ) {

            return $decoded;
        }

        return stripcslashes(
            substr(
                $value,
                1,
                -1
            )
        );
    }

    /*
     * ============================================================
     * camelCase
     * ============================================================
     */

    private function toCamelCase(
        string $key
    ): string {

        $key =
            trim($key);

        if ($key === '') {
            return $key;
        }

        return strtolower(
            $key[0]
        ) .
        substr(
            $key,
            1
        );
    }
}