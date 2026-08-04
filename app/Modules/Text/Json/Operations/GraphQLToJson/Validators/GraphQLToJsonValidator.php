<?php

namespace App\Modules\Text\Json\Operations\GraphqlToJson\Validators;

class GraphqlToJsonValidator
{

    public function validate(string $content): array
    {

        $errors=[];

        if(trim($content)===''){

            $errors[]='GraphQL cannot be empty.';

        }

        return $errors;

    }

}