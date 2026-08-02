<?php
namespace App\Modules\Text\Json\Operations\JsonToAvro\DTO;

class JsonToAvroResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $schemaContent,

        public readonly array $errors=[]

    ) {}

}