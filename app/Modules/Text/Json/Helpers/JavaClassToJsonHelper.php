<?php

namespace App\Modules\Text\Json\Helpers;

class JavaClassToJsonHelper
{
    public function convert(string $java): array
    {
        $result = [];

        preg_match_all(

            '/private\s+([A-Za-z0-9_<>, ?]+)\s+([A-Za-z0-9_]+)\s*;/',

            $java,

            $matches,

            PREG_SET_ORDER

        );

        foreach($matches as $match){

            $type = trim($match[1]);

            $name = trim($match[2]);

            $result[$name] = $this->defaultValue($type);

        }

        return $result;
    }

    private function defaultValue(string $type): mixed
    {
        $type = strtolower($type);

        if(str_contains($type,"string")){

            return "";

        }

        if(

            $type==="int" ||

            $type==="integer" ||

            $type==="long" ||

            $type==="short"

        ){

            return 0;

        }

        if(

            $type==="double" ||

            $type==="float"

        ){

            return 0.0;

        }

        if(

            $type==="boolean"

        ){

            return false;

        }

        if(

            str_contains($type,"list") ||

            str_contains($type,"array")

        ){

            return [];

        }

        return new \stdClass();
    }
}