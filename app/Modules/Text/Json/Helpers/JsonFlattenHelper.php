<?php

//namespace App\Modules\Text\Json\Operations\Flatten\Helpers;
namespace App\Modules\Text\Json\Helpers;

class JsonFlattenHelper
{
    public function flatten(array $data): array
    {
        $result = [];

        $this->walk(

            $data,

            '',

            $result

        );

        return $result;
    }

  private function walk(

    mixed $value,

    string $prefix,

    array &$result

): void
{

    /*
    -------------------------
    Primitive
    -------------------------
    */

    if (!is_array($value)) {

        $result[$prefix] = $value;

        return;

    }

    /*
    -------------------------
    Empty array/object
    -------------------------
    */

    if (empty($value)) {

        $result[$prefix] = [];

        return;

    }

    /*
    -------------------------
    Traverse children
    -------------------------
    */

    foreach (

        $value as $key => $child

    ) {

        $newKey =

            $prefix === ''

            ?

            (string)$key

            :

            $prefix.'.'.$key;

        $this->walk(

            $child,

            $newKey,

            $result

        );

    }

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

    public static function flattenStatic(array $data): array
{
    return (new self())->flatten($data);
}
}