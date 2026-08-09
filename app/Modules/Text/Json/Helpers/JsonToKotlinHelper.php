<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToKotlinHelper
{
    public function convert(string $json): string
    {
        $data = json_decode(
            trim($json),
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
         * DATA CLASS
         * =========================
         */

        $code = "data class Data(\n";

        $properties = [];

        foreach ($data as $key => $value) {

            $properties[] =
                "    val "
                . $this->sanitizeIdentifier($key)
                . ": "
                . $this->getType($value);
        }

        $code .= implode(
            ",\n",
            $properties
        );

        $code .= "\n)\n\n";

        /*
         * =========================
         * ACTUAL VALUES
         * =========================
         */

        $code .= "val data = Data(\n";

        $values = [];

        foreach ($data as $key => $value) {

            $values[] =
                "    "
                . $this->sanitizeIdentifier($key)
                . " = "
                . $this->toKotlinValue($value);
        }

        $code .= implode(
            ",\n",
            $values
        );

        $code .= "\n)\n";

        return $code;
    }

    private function getType($value): string
    {
        if (is_string($value)) {
            return "String";
        }

        if (is_int($value)) {
            return "Int";
        }

        if (is_float($value)) {
            return "Double";
        }

        if (is_bool($value)) {
            return "Boolean";
        }

        if ($value === null) {
            return "Any?";
        }

        if (is_array($value)) {

            if ($this->isList($value)) {

                if ($value === []) {
                    return "List<Any>";
                }

                return "List<"
                    . $this->getType($value[0])
                    . ">";
            }

            return "Map<String, Any>";
        }

        return "Any";
    }

    private function toKotlinValue($value): string
    {
        if (is_string($value)) {
            return '"' .
                $this->escapeKotlinString($value) .
                '"';
        }

        if (is_int($value)) {
            return (string) $value;
        }

        if (is_float($value)) {
            return $this->formatFloat($value);
        }

        if (is_bool($value)) {
            return $value ? "true" : "false";
        }

        if ($value === null) {
            return "null";
        }

        if (is_array($value)) {

            if ($this->isList($value)) {

                if ($value === []) {
                    return "emptyList()";
                }

                $items = [];

                foreach ($value as $item) {
                    $items[] =
                        $this->toKotlinValue($item);
                }

                return "listOf(\n"
                    . $this->indent(
                        implode(",\n", $items),
                        1
                    )
                    . "\n)";
            }

            $items = [];

            foreach ($value as $key => $item) {

                $items[] =
                    '"' .
                    $this->escapeKotlinString(
                        (string) $key
                    ) .
                    "\" to " .
                    $this->toKotlinValue($item);
            }

            return "mapOf(\n"
                . $this->indent(
                    implode(",\n", $items),
                    1
                )
                . "\n)";
        }

        return "null";
    }

    private function sanitizeIdentifier(
        string $key
    ): string {
        $key = preg_replace(
            '/[^A-Za-z0-9_]/',
            '_',
            $key
        );

        if ($key === '' || is_numeric($key[0])) {
            $key = '_' . $key;
        }

        return $key;
    }

    private function escapeKotlinString(
        string $value
    ): string {
        return addcslashes(
            $value,
            "\\\""
        );
    }

    private function formatFloat(float $value): string
    {
        return rtrim(
            rtrim(
                sprintf('%.15g', $value),
                '0'
            ),
            '.'
        );
    }

    private function isList(array $array): bool
    {
        return array_keys($array) === range(
            0,
            count($array) - 1
        );
    }

    private function indent(
        string $text,
        int $level
    ): string {
        $prefix = str_repeat(
            "    ",
            $level
        );

        return $prefix .
            str_replace(
                "\n",
                "\n" . $prefix,
                $text
            );
    }
}