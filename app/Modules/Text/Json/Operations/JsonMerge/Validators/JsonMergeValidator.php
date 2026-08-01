<?php

namespace App\Modules\Text\Json\Operations\JsonMerge\Validators;

class JsonMergeValidator
{
    /**
     * Validate JSON before ToCsvting.
     *
     * @return string[]
     */
  public function validate(
    string $left,
    string $right
): array
{
    $errors = [];

    foreach ([
        'Left JSON' => $left,
        'Right JSON' => $right
    ] as $name => $json) {

        if (trim($json) === '') {

            $errors[] = "$name cannot be empty.";
            continue;
        }

        json_decode($json);

        if (json_last_error() !== JSON_ERROR_NONE) {

            $errors[] =
                "$name : " .
                json_last_error_msg();

        }

    }

    return $errors;
}
}