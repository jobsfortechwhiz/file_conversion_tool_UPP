<?php

namespace App\Modules\Text\Json\Helpers;

class HclToJsonHelper
{

    public function convert(string $hcl): array
    {

        $lines = preg_split('/\r?\n/', $hcl);

        $stack=[];

        $current=[];

        $currentName=null;

        foreach($lines as $line){

            $line=trim($line);

            if($line===''){

                continue;

            }

            /*
            object start
            */

            if(str_ends_with($line,'{')){

                $name=trim(

                    str_replace(

                        ['=','{'],

                        '',

                        $line

                    )

                );

                $stack[]=[

                    $current,

                    $currentName

                ];

                $current=[];

                $currentName=$name;

                continue;

            }

            /*
            object end
            */

            if($line==='}'){

                [$parent,$parentName]=array_pop($stack);

                $parent[$currentName]=$current;

                $current=$parent;

                $currentName=$parentName;

                continue;

            }

            /*
            key=value
            */

            if(str_contains($line,'=')){

                [$key,$value]=array_map(

                    'trim',

                    explode(

                        '=',

                        $line,

                        2

                    )

                );

                $current[$key]=$this->parseValue($value);

            }

        }

        return $current;

    }

    private function parseValue(string $value): mixed
    {

        if($value==='true'){

            return true;

        }

        if($value==='false'){

            return false;

        }

        if(is_numeric($value)){

            return str_contains($value,'.')

                ? (float)$value

                : (int)$value;

        }

        return trim(

            $value,

            '"'

        );

    }

}