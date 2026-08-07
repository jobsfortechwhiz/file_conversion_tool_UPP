<?php

namespace App\Modules\Text\Json\Operations\TsvToJson\Validators;

class TsvToJsonValidator
{

    public function validate(
        string $content
    ): array
    {

        $errors = [];

        if(trim($content)==""){

            $errors[]="TSV content is empty.";

        }

        return $errors;

    }

}