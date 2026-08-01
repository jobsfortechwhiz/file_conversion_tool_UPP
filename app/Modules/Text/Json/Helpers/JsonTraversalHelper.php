<?php

//namespace App\Modules\Text\Json\Operations\SortKeys\Helpers;
namespace app\Modules\Text\Json\Helpers;

class JsonTraversalHelper
{
    /**
     * Recursively sort keys of associative arrays.
     * Numeric arrays keep their original order.
     */
    public function sortKeys(array $data): array
    {
        foreach ($data as $key => $value) {

            if (is_array($value)) {

                $data[$key] = $this->sortKeys($value);

            }

        }

        // Only sort associative arrays
        if ($this->isAssociative($data)) {

            ksort($data);

        }

        return $data;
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