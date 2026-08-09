<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToGoHelper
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

        $code = "package main\n\n";

        $code .= "type Data struct {\n";

        foreach ($data as $key => $value) {

            $fieldName = $this->toGoFieldName($key);

            $code .= "    "
                . $fieldName
                . " "
                . $this->getType($value)
                . ' `json:"'
                . $key
                . '"`'
                . "\n";
        }

        $code .= "}\n\n";

        /*
         * Actual values
         */
        $code .= "var data = Data{\n";

        foreach ($data as $key => $value) {

            $fieldName = $this->toGoFieldName($key);

            $code .= "    "
                . $fieldName
                . ": "
                . $this->toGoValue($value)
                . ",\n";
        }

        $code .= "}\n";

        return $code;
    }

    private function getType($value): string
    {
        if (is_string($value)) {
            return "string";
        }

        if (is_int($value)) {
            return "int";
        }

        if (is_float($value)) {
            return "float64";
        }

        if (is_bool($value)) {
            return "bool";
        }

        if ($value === null) {
            return "interface{}";
        }

        if (is_array($value)) {

            if ($this->isList($value)) {

                if ($value === []) {
                    return "[]interface{}";
                }

                return "[]"
                    . $this->getType($value[0]);
            }

            return "map[string]interface{}";
        }

        return "interface{}";
    }

    private function toGoValue($value): string
    {
        if (is_string($value)) {
            return '"' . $this->escapeGoString($value) . '"';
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
            return "nil";
        }

        if (is_array($value)) {

            if ($this->isList($value)) {

                if ($value === []) {
                    return "{}";
                }

                $items = [];

                foreach ($value as $item) {
                    $items[] = $this->toGoValue($item);
                }

                return "[]"
                    . $this->getType($value)
                    . "{\n"
                    . $this->indent(
                        implode(",\n", $items),
                        1
                    )
                    . "\n}";
            }

            $items = [];

            foreach ($value as $key => $item) {
                $items[] =
                    '"' .
                    $this->escapeGoString((string) $key) .
                    '": ' .
                    $this->toGoValue($item);
            }

            return "map[string]interface{}{\n"
                . $this->indent(
                    implode(",\n", $items),
                    1
                )
                . "\n}";
        }

        return "nil";
    }

    private function toGoFieldName(string $key): string
    {
        $key = preg_replace(
            '/[^A-Za-z0-9_]/',
            '_',
            $key
        );

        return ucfirst($key);
    }

    private function escapeGoString(string $value): string
    {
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