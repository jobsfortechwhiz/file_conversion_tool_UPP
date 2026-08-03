<?php

namespace App\Modules\Text\Json\Helpers;

class SqlToJsonHelper
{
    public function convert(string $sql): array
    {
        $rows = [];

        preg_match_all(

            '/INSERT\s+INTO\s+`?(\w+)`?\s*\((.*?)\)\s*VALUES\s*\((.*?)\)\s*;/is',

            $sql,

            $matches,

            PREG_SET_ORDER

        );

        foreach($matches as $match){

            $columns = array_map(

                fn($c)=>trim($c," `"),

                explode(",",$match[2])

            );

            $values = str_getcsv(

                $match[3],

                ",",

                "'",

                "\\"

            );

            $row=[];

            foreach($columns as $i=>$column){

                $row[$column] =

                    $this->parseValue(

                        $values[$i] ?? null

                    );

            }

            $rows[] = $row;

        }

        return $rows;
    }

    private function parseValue($value): mixed
    {
        if($value===null){

            return null;

        }

        $value = trim($value);

        if(strtoupper($value)=="NULL"){

            return null;

        }

        if($value==="1"){

            return true;

        }

        if($value==="0"){

            return false;

        }

        if(is_numeric($value)){

            return strpos($value,".")!==false

                ? (float)$value

                : (int)$value;

        }

        $decoded = json_decode($value,true);

        if(json_last_error()==JSON_ERROR_NONE){

            return $decoded;

        }

        return stripslashes($value);
    }
}