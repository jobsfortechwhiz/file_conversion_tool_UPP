<?php
namespace App\Modules\Text\Json\Operations\JsonToGraphQL\DTO;

class JsonToGraphQLResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $schemaContent,

        public readonly array $errors=[]

    ) {}

}