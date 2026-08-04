<?php

namespace App\Modules\Text\Json\Helpers;

class GraphqlToJsonHelper
{

    private array $types=[];

    public function convert(string $graphql): array
    {

        preg_match_all(

            '/type\s+(\w+)\s*\{(.*?)\}/s',

            $graphql,

            $matches,

            PREG_SET_ORDER

        );

        foreach($matches as $match){

            $this->types[$match[1]]=

                trim($match[2]);

        }

        return $this->buildObject("Root");

    }

    private function buildObject(string $type): array
    {

        $result=[];

        $body=$this->types[$type] ?? "";

        $lines=preg_split('/\r?\n/',$body);

        foreach($lines as $line){

            $line=trim($line);

            if($line===''){

                continue;

            }

            if(!str_contains($line,':')){

                continue;

            }

            [$name,$fieldType]=array_map(

                'trim',

                explode(':',$line,2)

            );

            $result[$name]=$this->defaultValue($fieldType);

        }

        return $result;

    }

    private function defaultValue(string $type): mixed
    {

        $type=str_replace(

            ['[',']'],

            '',

            $type

        );

        return match($type){

            'String'=>"",

            'Int'=>0,

            'Float'=>0.0,

            'Boolean'=>false,

            default=>$this->buildObject($type)

        };

    }

}