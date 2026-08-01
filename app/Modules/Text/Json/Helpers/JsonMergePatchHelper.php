<?php

//namespace App\Modules\Text\Json\Operations\JsonMergePatch\Helpers;
namespace App\Modules\Text\Json\Helpers;

class JsonMergePatchHelper
{
    public function build(
        mixed $left,
        mixed $right
    ): mixed
    {
        /*
        Primitive values
        */

        if (!is_array($left) || !is_array($right)) {

            return $right;

        }

        $patch = [];

        $allKeys = array_unique(
            array_merge(
                array_keys($left),
                array_keys($right)
            )
        );

        foreach ($allKeys as $key) {

            /*
            removed
            */

            if (!array_key_exists($key, $right)) {

                $patch[$key] = null;

                continue;

            }

            /*
            added
            */

            if (!array_key_exists($key, $left)) {

                $patch[$key] = $right[$key];

                continue;

            }

            /*
            recursive
            */

            if (
                is_array($left[$key]) &&
                is_array($right[$key])
            ) {

                $nested = $this->build(
                    $left[$key],
                    $right[$key]
                );

                if ($nested !== []) {

                    $patch[$key] = $nested;

                }

            } else {

                if ($left[$key] !== $right[$key]) {

                    $patch[$key] = $right[$key];

                }

            }

        }

        return $patch;
    }
}