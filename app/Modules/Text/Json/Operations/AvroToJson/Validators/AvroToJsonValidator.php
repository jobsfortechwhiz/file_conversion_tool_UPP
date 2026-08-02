<?php

namespace App\Modules\Text\Json\Operations\AvroToJson\Validators;

class AvroToJsonValidator
{
    /**
     * Validate JSON before ToCsvting.
     *
     * @return string[]
     */
public function validate(string $content): array
{
    $errors=[];

    if(trim($content)==''){
        $errors[]='Avro cannot be empty.';
    }

    return $errors;
}
}