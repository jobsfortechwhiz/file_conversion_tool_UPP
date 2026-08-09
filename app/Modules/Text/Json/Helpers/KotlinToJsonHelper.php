<?php

namespace App\Modules\Text\Json\Helpers;

class KotlinToJsonHelper
{
    public function convert(string $content): string
    {
        $content = trim($content);

        if ($content === '') {
            throw new \InvalidArgumentException(
                'Kotlin content cannot be empty.'
            );
        }

        $result = [];

        /*
         * String
         */
        preg_match_all(
            '/(?:val|var)\s+([A-Za-z_][A-Za-z0-9_]*)\s*=\s*"([^"]*)"/',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] = $match[2];
        }

        /*
         * List<String>
         *
         * val roles = listOf("Admin", "Developer")
         */
        preg_match_all(
            '/(?:val|var)\s+([A-Za-z_][A-Za-z0-9_]*)\s*=\s*listOf\s*\((.*?)\)/s',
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

        /*
         * Boolean
         */
        preg_match_all(
            '/(?:val|var)\s+([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(true|false)\b/i',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] =
                strtolower($match[2]) === 'true';
        }

        /*
         * Double / Float
         *
         * IMPORTANT:
         * Decimal MUST be processed before integer.
         */
        preg_match_all(
            '/(?:val|var)\s+([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(-?\d+\.\d+)/',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] = (float) $match[2];
        }

        /*
         * Integer
         */
        preg_match_all(
            '/(?:val|var)\s+([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(-?\d+)\b/',
            $content,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $match) {
            $result[$match[1]] = (int) $match[2];
        }

        if ($result === []) {
            throw new \InvalidArgumentException(
                'No Kotlin data assignments found.'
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