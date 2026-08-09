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

        $code = "type Data struct {\n";

        foreach ($data as $key => $value) {

            $field =
                ucfirst($key);

            $type =
                $this->getType($value);

            $code .=
                "    " .
                $field .
                " " .
                $type .
                " `json:\"" .
                $key .
                "\"`\n";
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

            if ($value === []) {
                return "[]interface{}";
            }

            if (array_keys($value) === range(
                0,
                count($value) - 1
            )) {
                return "[]" .
                    $this->getType($value[0]);
            }
        }

        return "interface{}";
    }
}