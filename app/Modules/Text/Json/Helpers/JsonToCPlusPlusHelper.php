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

        $code = "#include <string>\n";
        $code .= "#include <vector>\n\n";

        $code .= "struct Data {\n";

        foreach ($data as $key => $value) {

            $type = $this->getType($value);

            $code .=
                "    " .
                $type .
                " " .
                $key .
                ";\n";
        }

        $code .= "};\n";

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

            if (array_keys($value) === range(
                0,
                count($value) - 1
            )) {

                if ($value === []) {
                    return "std::vector<std::string>";
                }

                return "std::vector<" .
                    $this->getType($value[0]) .
                    ">";
            }

            return "std::string";
        }

        return "std::string";
    }
}