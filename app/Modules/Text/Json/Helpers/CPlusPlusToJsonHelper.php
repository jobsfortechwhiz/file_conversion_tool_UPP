<?php

namespace App\Modules\Text\Json\Helpers;

class CPlusPlusToJsonHelper
{
    public function convert(string $content): string
    {
        $content = trim($content);

        if ($content === '') {
            throw new \InvalidArgumentException(
                'C++ content cannot be empty.'
            );
        }

        $result = [];

        /*
         * ==========================================
         * std::string / string
         * ==========================================
         *
         * std::string name = "Alex";
         */
        preg_match_all(
            '/(?:std::string|string)\s+([A-Za-z_][A-Za-z0-9_]*)\s*=\s*"([^"]*)"\s*;/',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] = $match[2];
        }

        /*
         * ==========================================
         * double / float
         * ==========================================
         *
         * double salary = 55000.50;
         */
        preg_match_all(
            '/(?:double|float)\s+([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(-?\d+(?:\.\d+)?)\s*;/',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] = (float) $match[2];
        }

        /*
         * ==========================================
         * int / long / short
         * ==========================================
         *
         * int age = 25;
         */
        preg_match_all(
            '/(?:int|long|short)\s+([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(-?\d+)\s*;/',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] = (int) $match[2];
        }

        /*
         * ==========================================
         * bool
         * ==========================================
         *
         * bool active = true;
         */
        preg_match_all(
            '/bool\s+([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(true|false)\s*;/i',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] =
                strtolower($match[2]) === 'true';
        }

        /*
         * ==========================================
         * vector<string>
         * ==========================================
         *
         * std::vector<std::string> roles = {
         *     "Admin",
         *     "Developer"
         * };
         */
        preg_match_all(
            '/(?:std::)?vector\s*<\s*(?:std::)?string\s*>\s+([A-Za-z_][A-Za-z0-9_]*)\s*=\s*\{(.*?)\}\s*;/s',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {

            preg_match_all(
                '/"([^"]*)"/',
                $match[2],
                $items
            );

            $result[$match[1]] = $items[1] ?? [];
        }

        if ($result === []) {
            throw new \InvalidArgumentException(
                'No C++ data values found.'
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