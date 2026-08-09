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

        $code =
            "data class Data(\n";

        $properties = [];

        foreach ($data as $key => $value) {

            $properties[] =
                "    val " .
                $key .
                ": " .
                $this->getType($value);
        }

        $code .=
            implode(",\n", $properties);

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
            return "String?";
        }

        if (is_array($value)) {

            if ($value === []) {
                return "List<Any>";
            }

            if (array_keys($value) === range(
                0,
                count($value) - 1
            )) {

                return "List<" .
                    $this->getType($value[0]) .
                    ">";
            }
        }

        return "Any";
    }
}