<?php
namespace App\Modules\Text\Json\Operations\JsonToHcl\DTO;

class JsonToHclResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $schemaContent,

        public readonly array $errors=[]

    ) {}

}