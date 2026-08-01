<?php

namespace App\Modules\Text\Json\Helpers;

class JsonMergeHelper
{
    /**
     * Recursively merge two JSON arrays.
     *
     * Right JSON overrides Left JSON.
     */
    public function merge(array $left, array $right): array
    {
        foreach ($right as $key => $value) {

            // Key exists in both and both are associative arrays
            if (
                isset($left[$key]) &&
                is_array($left[$key]) &&
                is_array($value) &&
                $this->isAssociative($left[$key]) &&
                $this->isAssociative($value)
            ) {

                $left[$key] = $this->merge(
                    $left[$key],
                    $value
                );

                continue;
            }

            // Numeric arrays → replace completely
            if (
                is_array($value) &&
                !$this->isAssociative($value)
            ) {

                $left[$key] = $value;

                continue;
            }

            // Primitive values or new keys
            $left[$key] = $value;
        }

        return $left;
    }

    /**
     * Detect associative array.
     */
    private function isAssociative(array $array): bool
    {
        if ($array === []) {
            return false;
        }

        return array_keys($array) !== range(0, count($array) - 1);
    }
}