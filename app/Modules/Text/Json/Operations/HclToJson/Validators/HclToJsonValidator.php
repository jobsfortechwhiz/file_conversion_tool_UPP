<?php

namespace App\Modules\Text\Json\Operations\HclToJson\Validators;

class HclToJsonValidator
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
        $errors[]='Hcl cannot be empty.';
    }

    return $errors;
}
}