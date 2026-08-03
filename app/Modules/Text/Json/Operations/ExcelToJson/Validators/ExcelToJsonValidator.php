<?php

namespace App\Modules\Text\Json\Operations\ExcelToJson\Validators;

class ExcelToJsonValidator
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
        $errors[]='Excel cannot be empty.';
    }

    return $errors;
}
}