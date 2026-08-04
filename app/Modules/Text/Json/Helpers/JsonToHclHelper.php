<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToHclHelper
{

    public function convert(array $json): string
    {

        return $this->build($json);

    }

    private function build(

        array $data,

        int $indent=0

    ): string
    {

        $tab=str_repeat(

            "    ",

            $indent

        );

        $lines=[];

        foreach($data as $key=>$value){

            /*
            --------------------
            Primitive
            --------------------
            */

            if(!is_array($value)){

                $lines[]=$tab.

                $key.

                " = ".

                $this->formatValue($value);

                continue;

            }

            /*
            --------------------
            Object
            --------------------
            */

            if(!$this->isList($value)){

                $lines[]=$tab.$key." = {";

                $lines[]=$this->build(

                    $value,

                    $indent+1

                );

                $lines[]=$tab."}";

                continue;

            }

            /*
            --------------------
            Array
            --------------------
            */

            $lines[]=$tab.$key." = [";

            foreach($value as $item){

                if(is_array($item)){

                    $lines[]=$tab."    {";

                    $lines[]=$this->build(

                        $item,

                        $indent+2

                    );

                    $lines[]=$tab."    },";

                }

                else{

                    $lines[]=$tab."    ".

                    $this->formatValue($item).

                    ",";

                }

            }

            $lines[]=$tab."]";

        }

        return implode(

            PHP_EOL,

            $lines

        );

    }

    private function formatValue(

        mixed $value

    ): string
    {

        if(is_string($value)){

            return "\"".addslashes($value)."\"";

        }

        if(is_bool($value)){

            return $value ? "true":"false";

        }

        if($value===null){

            return "null";

        }

        return (string)$value;

    }

    private function isList(array $array): bool
    {

        if(function_exists("array_is_list")){

            return array_is_list($array);

        }

        return array_keys($array)===range(

            0,

            count($array)-1

        );

    }

}