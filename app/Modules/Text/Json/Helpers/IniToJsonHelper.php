<?php

namespace App\Modules\Text\Json\Helpers;

class IniToJsonHelper
{
    public function convert(string $ini): array
    {
        $parsed = parse_ini_string(

            $ini,

            true,

            INI_SCANNER_TYPED

        );

        if ($parsed === false) {

            return [];

        }

        $result = [];

        foreach ($parsed as $section => $values) {

            /*
            -------------------------
            Root Section
            -------------------------
            */

            if ($section === "Root") {

                foreach ($values as $key => $value) {

                    if ($value === "[]") {

                        $result[$key] = [];

                    } else {

                        $result[$key] = $value;

                    }

                }

                continue;

            }

            /*
            -------------------------
            Nested Section
            -------------------------
            */

            $parts = explode(".", $section);

            $base = lcfirst($parts[0]);

            /*
            Array Item
            */

            if (

                count($parts) == 2 &&

                is_numeric($parts[1])

            ) {

                $index = (int)$parts[1];

                $result[$base][$index] = $values;

            }

            /*
            Primitive Array
            */

            else {

                if ($this->isPrimitiveArray($values)) {

                    foreach ($values as $k => $v) {

                        $result[$base][(int)$k] = $v;

                    }

                }

                /*
                Nested Object
                */

                else {

                    $result[$base] = $values;

                }

            }

        }

        $this->sortArrays($result);

        return $result;
    }

    private function isPrimitiveArray(array $values): bool
    {
        foreach (array_keys($values) as $key) {

            if (!is_numeric($key)) {

                return false;

            }

        }

        return true;
    }

    private function sortArrays(array &$array): void
    {
        foreach ($array as &$value) {

            if (is_array($value)) {

                if (array_is_list($value)) {

                    ksort($value);

                    $value = array_values($value);

                } else {

                    $this->sortArrays($value);

                }

            }

        }

    }
}