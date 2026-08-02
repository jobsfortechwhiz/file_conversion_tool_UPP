<?php

namespace App\Modules\Text\Json\Helpers;

class JavaClassToJsonHelper
{
    public function convert(string $java): array
    {
        return $this->parseClass("Root", $java);
    }

    private function parseClass(
        string $className,
        string $java
    ): array {

        $result = [];

        preg_match(
            '/class\s+' . preg_quote($className,'/') . '\s*\{(.*?)\}/s',
            $java,
            $body
        );

        if(empty($body[1])){

            return [];

        }

        preg_match_all(

            '/(?:public|private|protected)\s+([A-Za-z0-9_<>,]+)\s+([A-Za-z0-9_]+)\s*;/',

            $body[1],

            $matches,

            PREG_SET_ORDER

        );

        foreach($matches as $match){

            $type = trim($match[1]);

            $name = trim($match[2]);

            /*
            List
            */

            if(str_starts_with($type,"List<")){

                $result[$name] = [];

                continue;

            }

            /*
            Primitive
            */

            if(in_array(
                strtolower($type),
                [
                    "string",
                    "integer",
                    "int",
                    "double",
                    "float",
                    "boolean",
                    "long",
                    "short"
                ]
            )){

                $result[$name] =

                    $this->defaultValue($type);

                continue;

            }

            /*
            Nested Object
            */

            $result[$name] =

                $this->parseClass(
                    $type,
                    $java
                );

        }

        return $result;
    }

    private function defaultValue(
        string $type
    ): mixed {

        return match(strtolower($type)){

            "string" => "",

            "integer",
            "int",
            "long",
            "short" => 0,

            "double",
            "float" => 0.0,

            "boolean" => false,

            default => null

        };

    }
}