<?php

namespace App\Modules\Text\Json\Operations\Base64ToJson\Validators;

class Base64ToJsonValidator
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
        $errors[]='Base64 cannot be empty.';
    }

    return $errors;
}
}