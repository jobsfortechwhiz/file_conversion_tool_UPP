<?php

namespace App\Modules\Text\Json\Operations\JsonToHcl\Validators;

class JsonToHclValidator
{

    public function validate(string $content): array
    {

        $errors=[];

        if(trim($content)===''){

            $errors[]='JSON cannot be empty.';

            return $errors;

        }

        json_decode($content);

        if(json_last_error()!=JSON_ERROR_NONE){

            $errors[]=json_last_error_msg();

        }

        return $errors;

    }

}