<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToCPlusPlusHelper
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

        $code = "#include <string>\n";
        $code .= "#include <vector>\n\n";

        $code .= "struct Data {\n";

        foreach ($data as $key => $value) {
            $code .= "    "
                . $this->getType($value)
                . " "
                . $this->sanitizeIdentifier($key)
                . ";\n";
        }

        $code .= "};\n\n";

        /*
         * Actual JSON values
         */
        $code .= "Data data{\n";

        $values = [];

        foreach ($data as $value) {
            $values[] = $this->toCppValue($value);
        }

        $code .= $this->indent(
            implode(",\n", $values),
            1
        );

        $code .= "\n};\n";

        return $code;
    }

    private function getType($value): string
    {
        if (is_string($value)) {
            return "std::string";
        }

        if (is_int($value)) {
            return "int";
        }

        if (is_float($value)) {
            return "double";
        }

        if (is_bool($value)) {
            return "bool";
        }

        if ($value === null) {
            return "std::string";
        }

        if (is_array($value)) {

            if ($this->isList($value)) {

                if ($value === []) {
                    return "std::vector<std::string>";
                }

                return "std::vector<"
                    . $this->getType($value[0])
                    . ">";
            }

            return "std::string";
        }

        return "std::string";
    }

    private function toCppValue($value): string
    {
        if (is_string($value)) {
            return '"' . $this->escapeCppString($value) . '"';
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
            return '""';
        }

        if (is_array($value)) {

            if ($this->isList($value)) {

                if ($value === []) {
                    return "{}";
                }

                $items = [];

                foreach ($value as $item) {
                    $items[] = $this->toCppValue($item);
                }

                return "{\n"
                    . $this->indent(
                        implode(",\n", $items),
                        1
                    )
                    . "\n}";
            }

            /*
             * Nested object.
             *
             * For the current simple Data structure,
             * represent nested objects as JSON strings.
             */
            return '"'
                . $this->escapeCppString(
                    json_encode(
                        $value,
                        JSON_UNESCAPED_UNICODE |
                        JSON_UNESCAPED_SLASHES
                    )
                )
                . '"';
        }

        return '""';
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

    private function escapeCppString(string $value): string
    {
        return addcslashes(
            $value,
            "\\\""
        );
    }

    private function isList(array $array): bool
    {
        return array_keys($array) === range(
            0,
            count($array) - 1
        );
    }

    private function sanitizeIdentifier(string $key): string
    {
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