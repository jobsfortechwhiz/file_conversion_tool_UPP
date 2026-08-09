<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToCSharpHelper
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
                'JSON root must be an object.'
            );
        }

        /*
         * =========================
         * CLASS PROPERTIES
         * =========================
         */

        $properties = [];

        foreach ($data as $key => $value) {

            $propertyName =
                $this->toPascalCase($key);

            $type =
                $this->getCSharpType($value);

            $properties[] =
                '    public ' .
                $type .
                ' ' .
                $propertyName .
                ' { get; set; }';
        }

        $class =
            "using System.Collections.Generic;\n\n" .
            "public class Data\n" .
            "{\n" .
            implode("\n", $properties) .
            "\n}\n\n";

        /*
         * =========================
         * OBJECT INITIALIZATION
         * =========================
         */

        $initializers = [];

        foreach ($data as $key => $value) {

            $propertyName =
                $this->toPascalCase($key);

            $initializers[] =
                $this->formatCSharpValue(
                    $value,
                    $this->getCSharpType($value),
                    1
                );
        }

        /*
         * We need property names together with
         * formatted values.
         */
        $initializerLines = [];

        foreach ($data as $key => $value) {

            $propertyName =
                $this->toPascalCase($key);

            $formattedValue =
                $this->formatCSharpValue(
                    $value,
                    $this->getCSharpType($value),
                    1
                );

            $initializerLines[] =
                '    ' .
                $propertyName .
                ' = ' .
                $formattedValue .
                ',';
        }

        $object =
            "var data = new Data\n" .
            "{\n" .
            implode("\n", $initializerLines) .
            "\n};\n";

        return $class . $object;
    }

    private function getCSharpType($value): string
    {
        if (is_string($value)) {
            return 'string';
        }

        if (is_int($value)) {
            return 'int';
        }

        if (is_float($value)) {
            return 'double';
        }

        if (is_bool($value)) {
            return 'bool';
        }

        if ($value === null) {
            return 'object';
        }

        if (is_array($value)) {

            /*
             * Empty array
             */
            if ($value === []) {
                return 'List<object>';
            }

            /*
             * Sequential array
             */
            if (
                array_keys($value) ===
                range(0, count($value) - 1)
            ) {

                $types = [];

                foreach ($value as $item) {
                    $types[] =
                        $this->getCSharpType($item);
                }

                $types =
                    array_unique($types);

                /*
                 * All elements have same type.
                 */
                if (count($types) === 1) {

                    return 'List<' .
                        $types[0] .
                        '>';
                }

                return 'List<object>';
            }

            /*
             * Nested object
             */
            return 'Dictionary<string, object>';
        }

        return 'object';
    }

    private function formatCSharpValue(
        $value,
        string $type,
        int $indent = 1
    ): string {

        /*
         * STRING
         */
        if (is_string($value)) {

            return '"' .
                $this->escapeCSharpString($value) .
                '"';
        }

        /*
         * BOOLEAN
         */
        if (is_bool($value)) {
            return $value ? 'true' : 'false';
        }

        /*
         * NULL
         */
        if ($value === null) {
            return 'null';
        }

        /*
         * INTEGER / FLOAT
         */
        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        /*
         * ARRAY
         */
        if (is_array($value)) {

            if ($value === []) {
                return 'new List<object>()';
            }

            /*
             * Sequential array
             */
            if (
                array_keys($value) ===
                range(0, count($value) - 1)
            ) {

                $elementType =
                    $this->getCSharpArrayElementType(
                        $value
                    );

                $lines = [];

                foreach ($value as $item) {

                    $lines[] =
                        'new ' .
                        $elementType .
                        ' ' .
                        $this->formatCSharpValue(
                            $item,
                            $elementType,
                            $indent + 1
                        );
                }

                /*
                 * Simpler List syntax.
                 */
                $items = [];

                foreach ($value as $item) {

                    $items[] =
                        $this->formatCSharpValue(
                            $item,
                            $elementType,
                            $indent + 1
                        );
                }

                if ($items === []) {
                    return 'new List<' .
                        $elementType .
                        '>()';
                }

                $spaces =
                    str_repeat(
                        '    ',
                        $indent + 1
                    );

                $closingSpaces =
                    str_repeat(
                        '    ',
                        $indent
                    );

                return
                    "new List<" .
                    $elementType .
                    ">\n" .
                    $closingSpaces .
                    "{\n" .
                    $spaces .
                    implode(
                        ",\n" . $spaces,
                        $items
                    ) .
                    "\n" .
                    $closingSpaces .
                    "}";
            }

            /*
             * Associative object.
             */
            $spaces =
                str_repeat(
                    '    ',
                    $indent + 1
                );

            $closingSpaces =
                str_repeat(
                    '    ',
                    $indent
                );

            $items = [];

            foreach ($value as $key => $item) {

                $items[] =
                    '{ "' .
                    $this->escapeCSharpString($key) .
                    '", ' .
                    $this->formatCSharpValue(
                        $item,
                        $this->getCSharpType($item),
                        $indent + 1
                    ) .
                    ' }';
            }

            return
                "new Dictionary<string, object>\n" .
                $closingSpaces .
                "{\n" .
                $spaces .
                implode(
                    ",\n" . $spaces,
                    $items
                ) .
                "\n" .
                $closingSpaces .
                "}";
        }

        return 'null';
    }

    private function getCSharpArrayElementType(
        array $value
    ): string {

        $types = [];

        foreach ($value as $item) {
            $types[] =
                $this->getCSharpType($item);
        }

        $types =
            array_unique($types);

        if (count($types) === 1) {
            return $types[0];
        }

        return 'object';
    }

    private function toPascalCase(string $key): string
    {
        $key = preg_replace(
            '/([a-z])([A-Z])/',
            '$1 $2',
            $key
        );

        $key = str_replace(
            ['_', '-'],
            ' ',
            $key
        );

        $key = ucwords($key);

        return str_replace(
            ' ',
            '',
            $key
        );
    }

    private function escapeCSharpString(
        string $value
    ): string {

        return str_replace(
            [
                '\\',
                '"',
                "\r",
                "\n",
                "\t"
            ],
            [
                '\\\\',
                '\\"',
                '\\r',
                '\\n',
                '\\t'
            ],
            $value
        );
    }
}