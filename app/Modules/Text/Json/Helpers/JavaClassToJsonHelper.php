<?php

namespace App\Modules\Text\Json\Helpers;

class JavaClassToJsonHelper
{
    public function convert(string $content): string
    {
        $content = trim($content);

        if ($content === '') {
            throw new \InvalidArgumentException(
                'Java content cannot be empty.'
            );
        }

        $result = [];

        /*
         * String properties
         *
         * this.name = "Alex";
         */
        if (preg_match_all(
            '/this->([A-Za-z_][A-Za-z0-9_]*)\s*=\s*"([^"]*)"\s*;/',
            $content,
            $matches,
            PREG_SET_ORDER
        )) {
            foreach ($matches as $match) {
                $result[$match[1]] = $match[2];
            }
        }

        /*
         * String properties with Java syntax:
         *
         * this.name = "Alex";
         *
         * Java uses "." rather than "->".
         */
        if (preg_match_all(
            '/this\.([A-Za-z_][A-Za-z0-9_]*)\s*=\s*"([^"]*)"\s*;/',
            $content,
            $matches,
            PREG_SET_ORDER
        )) {
            foreach ($matches as $match) {
                $result[$match[1]] = $match[2];
            }
        }

        /*
         * List:
         *
         * this.roles =
         * new ArrayList<>(Arrays.asList(
         *     "Admin",
         *     "Developer"
         * ));
         */
        if (preg_match_all(
            '/this\.([A-Za-z_][A-Za-z0-9_]*)\s*=\s*new\s+ArrayList<[^>]*>\s*\(\s*Arrays\.asList\s*\((.*?)\)\s*\)\s*;/s',
            $content,
            $matches,
            PREG_SET_ORDER
        )) {
            foreach ($matches as $match) {

                $items = [];

                preg_match_all(
                    '/"((?:\\\\.|[^"])*)"/',
                    $match[2],
                    $itemMatches
                );

                foreach ($itemMatches[1] as $item) {
                    $items[] = stripcslashes($item);
                }

                $result[$match[1]] = $items;
            }
        }

        /*
         * Boolean
         */
        if (preg_match_all(
            '/this\.([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(true|false)\s*;/i',
            $content,
            $matches,
            PREG_SET_ORDER
        )) {
            foreach ($matches as $match) {
                $result[$match[1]] =
                    strtolower($match[2]) === 'true';
            }
        }

        /*
         * Integer / decimal
         */
        if (preg_match_all(
            '/this\.([A-Za-z_][A-Za-z0-9_]*)\s*=\s*(-?\d+(?:\.\d+)?)\s*;/',
            $content,
            $matches,
            PREG_SET_ORDER
        )) {
            foreach ($matches as $match) {

                $value = $match[2];

                $result[$match[1]] =
                    str_contains($value, '.')
                        ? (float) $value
                        : (int) $value;
            }
        }

        if ($result === []) {
            throw new \InvalidArgumentException(
                'No Java property assignments found.'
            );
        }

        return json_encode(
            $result,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_SLASHES
        );
    }
}