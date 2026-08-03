<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToIniHelper
{
    public function convert(array $json): string
    {
        $sections = [];

        $this->buildSection(
            "Root",
            $json,
            $sections
        );

        $output = [];

        foreach ($sections as $section => $values) {

            $output[] = "[{$section}]";

            foreach ($values as $key => $value) {

                if (is_bool($value)) {

                    $value = $value ? "true" : "false";

                } elseif ($value === null) {

                    $value = "";

                }

                $output[] = "{$key}={$value}";
            }

            $output[] = "";
        }

        return implode(PHP_EOL, $output);
    }

    private function buildSection(
        string $section,
        array $data,
        array &$sections
    ): void {

    

        foreach ($data as $key => $value) {

            /*
            -------------------------
            Primitive
            -------------------------
            */

            if (!is_array($value)) {

                $sections[$section][$key] = $value;

                continue;

            }

            log_message('error', 'KEY = '.$key);
log_message('error', 'TYPE = '.gettype($value));

if (is_array($value)) {

    log_message(
        'error',
        'isList = '.($this->isList($value) ? 'YES' : 'NO')
    );

}

            /*
            -------------------------
            Object
            -------------------------
            */

            if (!$this->isList($value)) {

                $this->buildSection(

                    ucfirst($key),

                    $value,

                    $sections

                );

                continue;

            }

            /*
            -------------------------
            Array
            -------------------------
            */

            if (empty($value)) {

                $sections[$section][$key] = "[]";

                continue;

            }

            /*
            Primitive Array
            */

            if (!is_array($value[0])) {

                foreach ($value as $index => $item) {

                    $sections[ucfirst($key)]["{$index}"] = $item;

                }

                continue;

            }

            /*
            Object Array
            */

            foreach ($value as $index => $object) {

                $this->buildSection(

                    ucfirst($key) . "." . $index,

                    $object,

                    $sections

                );

            }

        }

    }

    private function isList(array $array): bool
    {
        if (function_exists("array_is_list")) {

            return array_is_list($array);

        }

        return array_keys($array) === range(

            0,

            count($array) - 1

        );
    }
}