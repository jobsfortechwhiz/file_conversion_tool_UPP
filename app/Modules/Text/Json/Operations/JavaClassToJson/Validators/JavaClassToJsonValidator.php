<?php

namespace App\Modules\Text\Json\Operations\JavaClassToJson\Validators;

class JavaClassToJsonValidator
{
    public function validate(string $content): array
    {
        $errors=[];

        if(trim($content)===""){

            $errors[]="Java class cannot be empty.";

            return $errors;

        }

        if(

            !preg_match('/class\s+[A-Za-z_][A-Za-z0-9_]*/',$content)

        ){

            $errors[]="Invalid Java class.";

        }

        return $errors;
    }
}