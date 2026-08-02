<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToAvroHelper
{
    public function convert(array $json): array
    {
        if (array_is_list($json)) {
            $json = $json[0] ?? [];
        }

        return [
            "type"   => "record",
            "name"   => "Root",
            "fields" => $this->buildFields($json)
        ];
    }

    private function buildFields(array $data): array
    {
        $fields = [];

        foreach ($data as $key => $value) {

            $fields[] = [
                "name" => $key,
                "type" => $this->detectType($key, $value)
            ];

        }

        return $fields;
    }

    private function detectType(string $name, mixed $value): mixed
    {
        if (is_string($value)) return "string";

        if (is_int($value)) return "int";

        if (is_float($value)) return "double";

        if (is_bool($value)) return "boolean";

        if (is_null($value)) return "null";

        if (is_array($value)) {

            /*
            object
            */

            if (!array_is_list($value)) {

                return [
                    "type" => "record",
                    "name" => ucfirst($name),
                    "fields" => $this->buildFields($value)
                ];

            }

            /*
            list
            */

            $item = $value[0] ?? "";

            return [
                "type"  => "array",
                "items" => $this->detectType(
                    ucfirst(rtrim($name, "s")),
                    $item
                )
            ];

        }

        return "string";
    }
}