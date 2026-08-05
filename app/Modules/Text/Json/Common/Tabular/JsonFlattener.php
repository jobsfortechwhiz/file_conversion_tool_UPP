<?php

namespace App\Modules\Text\Json\Common\Tabular;

class JsonFlattener
{

    public function flatten(array $json): array
    {
        $row = [];

        $this->walk(

            $json,

            "",

            $row

        );

        return $row;
    }

    private function walk(

        mixed $value,

        string $path,

        array &$row

    ): void {

        /*
        Primitive
        */

        if (

            !is_array($value)

        ) {

            $row[$path] = $value;

            return;
        }

        /*
        Empty array
        */

        if (

            $value === []

        ) {

            $row[$path] = [];

            return;
        }

        /*
        Traverse
        */

        foreach (

            $value as $key => $child

        ) {

            $newPath =

                $path === ""

                ? (string)$key

                : $path . "." . $key;

            $this->walk(

                $child,

                $newPath,

                $row

            );

        }

    }

}