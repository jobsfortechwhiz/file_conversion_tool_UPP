<?php

namespace App\Modules\Text\Json\Helpers;

class JsonToPropertiesHelper
{

public function convert(array $json): string
{
    /*
    ----------------------------------
    If root is an array containing
    one object, unwrap it.
    ----------------------------------
    */

    if (

        $this->isList($json)

        &&

        count($json)==1

        &&

        is_array($json[0])

    ){

        $json = $json[0];

    }

    $flat=[];

    $this->flatten(

        $json,

        "",

        $flat

    );

    $lines=[];

    foreach($flat as $key=>$value){

        if(is_bool($value)){

            $value =

                $value

                ?

                "true"

                :

                "false";

        }

        elseif($value===null){

            $value="";

        }

        $lines[] =

            $key

            ."="

            .$value;

    }

    return implode(

        PHP_EOL,

        $lines

    );
}
private function isList(array $array): bool
{
    if (function_exists('array_is_list')) {

        return array_is_list($array);

    }

    return array_keys($array) === range(

        0,

        count($array) - 1

    );
}
private function flatten(
    mixed $value,
    string $prefix = '',
    array &$result = []
): void {

    /*
    --------------------------
    Object
    --------------------------
    */

    if (
        is_array($value) &&
        !$this->isList($value)
    ) {

        foreach ($value as $key => $val) {

            $newPrefix =

                $prefix === ''

                ? $key

                : $prefix . '.' . $key;

            $this->flatten(

                $val,

                $newPrefix,

                $result

            );

        }

        return;

    }

    /*
    --------------------------
    List
    --------------------------
    */
/*
--------------------------
List
--------------------------
*/

if (is_array($value)) {

    foreach ($value as $index => $val) {

        $newPrefix =

            $prefix === ''

            ? (string)$index

            : $prefix . '.' . $index;

        $this->flatten(

            $val,

            $newPrefix,

            $result

        );

    }

    return;

}

    /*
    --------------------------
    Primitive
    --------------------------
    */

    $result[$prefix] = $value;
}

}