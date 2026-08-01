<?php

//namespace App\Modules\Text\Json\Operations\SortKeys\Helpers;
namespace App\Modules\Text\Json\Helpers;
class JsonSortKeysHelper
{
    public function sort(mixed $value): mixed
    {

        if (!is_array($value)) {

            return $value;

        }

        /*
        -----------------------
        Object
        -----------------------
        */

        if ($this->isAssociative($value)) {

            ksort($value);

        }

        /*
        -----------------------
        Recursive
        -----------------------
        */

        foreach ($value as $key=>$child) {

            $value[$key] =

                $this->sort($child);

        }

        return $value;

    }

    private function isAssociative(
        array $array
    ): bool
    {
        return array_keys($array)

            !==

            range(

                0,

                count($array)-1

            );
    }
}