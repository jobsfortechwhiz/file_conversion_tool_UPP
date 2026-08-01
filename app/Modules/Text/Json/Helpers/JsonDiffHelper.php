<?php

//namespace App\Modules\Text\Json\Operations\JsonDiff\Helpers;
namespace App\Modules\Text\Json\Helpers;

class JsonDiffHelper
{
    public function compare(
        mixed $left,
        mixed $right,
        string $path = ''
    ): array
    {
        $differences = [];

        /*
        -------------------------
        Type changed
        -------------------------
        */

        if (gettype($left) !== gettype($right)) {

            $differences[] = [

                'path' => $path,

                'type' => 'type_changed',

                'oldValue' => $left,

                'newValue' => $right

            ];

            return $differences;
        }

        /*
        -------------------------
        Primitive values
        -------------------------
        */

        if (!is_array($left)) {

            if ($left !== $right) {

                $differences[] = [

                    'path' => $path,

                    'type' => 'modified',

                    'oldValue' => $left,

                    'newValue' => $right

                ];

            }

            return $differences;
        }

        /*
        -------------------------
        Arrays / Objects
        -------------------------
        */

        $allKeys = array_unique(

            array_merge(

                array_keys($left),

                array_keys($right)

            )

        );

        foreach ($allKeys as $key) {

            $newPath =

                $path === ''

                ? (string)$key

                : $path . '.' . $key;

            /*
            Added
            */

            if (!array_key_exists($key, $left)) {

                $differences[] = [

                    'path' => $newPath,

                    'type' => 'added',

                    'newValue' => $right[$key]

                ];

                continue;
            }

            /*
            Removed
            */

            if (!array_key_exists($key, $right)) {

                $differences[] = [

                    'path' => $newPath,

                    'type' => 'removed',

                    'oldValue' => $left[$key]

                ];

                continue;
            }

            /*
            Recursive compare
            */

            $differences = array_merge(

                $differences,

                $this->compare(

                    $left[$key],

                    $right[$key],

                    $newPath

                )

            );

        }

        return $differences;
    }
}