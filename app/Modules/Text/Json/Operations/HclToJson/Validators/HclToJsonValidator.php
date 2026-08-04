<?php

namespace App\Modules\Text\Json\Operations\HclToJson\Validators;

class HclToJsonValidator
{

    public function validate(string $content): array
    {

        $errors=[];

        if(trim($content)===''){

            $errors[]='HCL cannot be empty.';

        }

        return $errors;

    }

}