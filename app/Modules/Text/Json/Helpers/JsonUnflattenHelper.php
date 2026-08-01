<?php

//namespace App\Modules\Text\Json\Operations\Unflatten\Helpers;
namespace App\Modules\Text\Json\Helpers;

class JsonUnflattenHelper
{
    public function unflatten(array $flat): array
    {
        $result = [];

        foreach ($flat as $path => $value) {

            $this->insert(

                $result,

                explode('.', $path),

                $value

            );

        }

        return $result;
    }

  private function insert(
    array &$target,
    array $parts,
    mixed $value
): void
{
    $current = &$target;

    foreach ($parts as $index => $part) {

        $last = ($index === count($parts) - 1);

        /*
        --------------------------------
        Numeric key?
        --------------------------------
        */

        if (ctype_digit($part)) {

            $part = (int) $part;

        }

        if ($last) {

            $current[$part] = $value;

            return;

        }

        if (!isset($current[$part])) {

            $current[$part] = [];

        }

        $current = &$current[$part];
    }
}
}