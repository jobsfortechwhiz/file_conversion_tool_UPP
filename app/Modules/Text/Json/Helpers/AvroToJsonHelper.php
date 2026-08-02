<?php

namespace App\Modules\Text\Json\Helpers;

class AvroToJsonHelper
{
    public function convert(array $schema): array
    {
        return $this->buildObject(

            $schema["fields"] ?? []

        );
    }

    private function buildObject(array $fields): array
    {
        $result=[];

        foreach($fields as $field){

            $result[$field["name"]]=

                $this->defaultValue(

                    $field["type"]

                );

        }

        return $result;
    }

    private function defaultValue(mixed $type): mixed
    {
        if(is_string($type)){

            return match($type){

                "string"=>"",

                "int"=>0,

                "long"=>0,

                "double"=>0,

                "float"=>0,

                "boolean"=>false,

                default=>null

            };

        }

        /*
        record
        */

        if(

            is_array($type)

            &&

            ($type["type"] ?? "")=="record"

        ){

            return $this->buildObject(

                $type["fields"]

            );

        }

        /*
        array
        */

        if(

            is_array($type)

            &&

            ($type["type"] ?? "")=="array"

        ){

            return [];

        }

        return null;
    }
}