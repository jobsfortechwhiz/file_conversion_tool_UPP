<?php

namespace App\Modules\Text\Json\Operations\GraphQLToJson\Validators;

class GraphQLToJsonValidator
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
        $errors[]='GraphQL cannot be empty.';
    }

    return $errors;
}
}