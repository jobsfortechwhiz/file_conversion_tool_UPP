<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToPythonHelper
{
    public function convert(string $json): string
    {
        $data = json_decode(
            $json,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        return "data = " . $this->convertValue($data, 0) . PHP_EOL;
    }

    private function convertValue(mixed $value, int $level): string
    {
        if (is_array($value)) {

            if ($this->isAssociative($value)) {

                if ($value === []) {
                    return "{}";
                }

                $indent = str_repeat("    ", $level);
                $childIndent = str_repeat("    ", $level + 1);

                $lines = ["{"];

                foreach ($value as $key => $item) {

                    $pythonKey = "'" .
                        str_replace(
                            "'",
                            "\\'",
                            (string) $key
                        ) .
                        "'";

                    $lines[] =
                        $childIndent .
                        $pythonKey .
                        ": " .
                        $this->convertValue(
                            $item,
                            $level + 1
                        ) .
                        ",";
                }

                $lines[] = $indent . "}";

                return implode(
                    PHP_EOL,
                    $lines
                );
            }

            if ($value === []) {
                return "[]";
            }

            $items = [];

            foreach ($value as $item) {
                $items[] = $this->convertValue(
                    $item,
                    $level
                );
            }

            return "[" .
                implode(", ", $items) .
                "]";
        }

        if ($value === true) {
            return "True";
        }

        if ($value === false) {
            return "False";
        }

        if ($value === null) {
            return "None";
        }

        if (is_string($value)) {
            return "'" .
                str_replace(
                    "'",
                    "\\'",
                    $value
                ) .
                "'";
        }

        if (is_int($value) || is_float($value)) {
            return (string) $value;
        }

        return "None";
    }

    private function isAssociative(array $array): bool
    {
        if ($array === []) {
            return false;
        }

        return array_keys($array) !==
            range(
                0,
                count($array) - 1
            );
    }
}