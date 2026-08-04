<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToGraphqlHelper
{

    private array $types=[];

    public function convert(array $json): string
    {

        $this->buildType(

            "Root",

            $json

        );

        return implode(

            PHP_EOL.PHP_EOL,

            $this->types

        );

    }

    private function buildType(

        string $typeName,

        array $object

    ): void
    {

        $code=[];

        $code[]="type {$typeName} {";

        foreach($object as $key=>$value){

            $graphqlType=$this->resolveType(

                ucfirst($key),

                $value

            );

            $code[]="    {$key}: {$graphqlType}";

        }

        $code[]="}";

        $this->types[] = implode(

            PHP_EOL,

            $code

        );

    }

    private function resolveType(

        string $name,

        mixed $value

    ): string
    {

        if(is_string($value)){

            return "String";

        }

        if(is_int($value)){

            return "Int";

        }

        if(is_float($value)){

            return "Float";

        }

        if(is_bool($value)){

            return "Boolean";

        }

        if($value===null){

            return "String";

        }

        if(is_array($value)){

            if($this->isList($value)){

                if(empty($value)){

                    return "[String]";

                }

                $first=$value[0];

                if(is_array($first)){

                    $this->buildType(

                        $name,

                        $first

                    );

                    return "[{$name}]";

                }

                return "[".

                    $this->resolveType(

                        $name,

                        $first

                    ).

                    "]";

            }

            $this->buildType(

                $name,

                $value

            );

            return $name;

        }

        return "String";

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