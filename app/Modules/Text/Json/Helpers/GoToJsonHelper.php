<?php

namespace App\Modules\Text\Json\Helpers;

class GoToJsonHelper
{
    public function convert(string $content): string
    {
        $content = trim($content);

        if ($content === '') {
            throw new \InvalidArgumentException(
                'Go content cannot be empty.'
            );
        }

        $result = [];

        /*
         * =========================================================
         * 1. Go variable assignments
         * =========================================================
         *
         * var name string = "Alex"
         * var age int = 25
         * var salary float64 = 55000.50
         * var active bool = true
         */

        /*
         * String
         */
        preg_match_all(
            '/\bvar\s+([A-Za-z_]\w*)\s+string\s*=\s*"([^"]*)"/',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] = $match[2];
        }

        /*
         * Integer
         */
        preg_match_all(
            '/\bvar\s+([A-Za-z_]\w*)\s+int\s*=\s*(-?\d+)/',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] = (int) $match[2];
        }

        /*
         * Float
         */
        preg_match_all(
            '/\bvar\s+([A-Za-z_]\w*)\s+float64\s*=\s*(-?\d+(?:\.\d+)?)/',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] = (float) $match[2];
        }

        /*
         * Boolean
         */
        preg_match_all(
            '/\bvar\s+([A-Za-z_]\w*)\s+bool\s*=\s*(true|false)\b/i',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] =
                strtolower($match[2]) === 'true';
        }

        /*
         * =========================================================
         * 2. Go struct fields with JSON tags
         * =========================================================
         *
         * Example:
         *
         * type Data struct {
         *     Name   string  `json:"name"`
         *     Age    int     `json:"age"`
         *     Salary float64 `json:"salary"`
         *     Active bool    `json:"active"`
         * }
         *
         * Since a struct declaration contains no actual values,
         * we create sensible JSON placeholder values.
         */

        preg_match_all(
            '/^\s*([A-Za-z_]\w*)\s+(string|int|int32|int64|float32|float64|bool)\s+`json:"([^"]+)"/m',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {

            $fieldName = $match[3];
            $fieldType = strtolower($match[2]);

            /*
             * Ignore json:"-" fields.
             */
            if ($fieldName === '-') {
                continue;
            }

            /*
             * Remove ",omitempty" etc.
             */
            $fieldName = explode(',', $fieldName)[0];

            /*
             * Do not overwrite actual values obtained
             * from var assignments.
             */
            if (array_key_exists($fieldName, $result)) {
                continue;
            }

            switch ($fieldType) {

                case 'string':
                    $result[$fieldName] = '';

                    break;

                case 'int':
                case 'int32':
                case 'int64':
                    $result[$fieldName] = 0;

                    break;

                case 'float32':
                case 'float64':
                    $result[$fieldName] = 0.0;

                    break;

                case 'bool':
                    $result[$fieldName] = false;

                    break;
            }
        }

        /*
         * =========================================================
         * No data
         * =========================================================
         */

        if ($result === []) {
            throw new \InvalidArgumentException(
                'No Go data values or JSON-tagged struct fields found.'
            );
        }

        return json_encode(
            $result,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_SLASHES |
            JSON_UNESCAPED_UNICODE
        );
    }
}