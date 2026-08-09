<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToTypeScriptHelper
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

        $properties = [];

        foreach ($data as $key => $value) {

            $type = $this->getType($value);

            $properties[] =
                '    ' .
                $key .
                ': ' .
                $type .
                ';';
        }

        $interface =
            "interface Data {\n" .
            implode("\n", $properties) .
            "\n}\n\n";

        $formattedJson = json_encode(
            $data,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_SLASHES |
            JSON_UNESCAPED_UNICODE
        );

        if ($formattedJson === false) {
            throw new \RuntimeException(
                'Unable to generate TypeScript.'
            );
        }

        return
            $interface .
            "const data: Data = " .
            $formattedJson .
            ";\n";
    }

    private function getType($value): string
    {
        if (is_string($value)) {
            return 'string';
        }

        if (is_int($value) || is_float($value)) {
            return 'number';
        }

        if (is_bool($value)) {
            return 'boolean';
        }

        if ($value === null) {
            return 'null';
        }

        if (is_array($value)) {

            if ($value === []) {
                return 'any[]';
            }

            if (
                array_keys($value) ===
                range(0, count($value) - 1)
            ) {

                /*
                 * Detect array element type.
                 */
                $types = [];

                foreach ($value as $item) {
                    $types[] = $this->getType($item);
                }

                $types = array_unique($types);

                if (count($types) === 1) {
                    return $types[0] . '[]';
                }

                return 'any[]';
            }

            return 'object';
        }

        return 'any';
    }
}