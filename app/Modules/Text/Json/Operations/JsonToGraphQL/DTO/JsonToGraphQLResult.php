<?php

namespace App\Modules\Text\Json\Operations\JsonToGraphql\DTO;

class JsonToGraphqlResult
{
    public function __construct(

        public bool $success,

        public string $graphqlContent,

        public array $errors=[]

    ) {
    }
}