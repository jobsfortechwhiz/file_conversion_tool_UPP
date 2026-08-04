<?php

namespace App\Modules\Text\Json\Operations\GraphqlToJson\DTO;

class GraphqlToJsonResult
{
    public function __construct(

        public bool $success,

        public string $jsonContent,

        public array $errors=[]

    ) {}
}