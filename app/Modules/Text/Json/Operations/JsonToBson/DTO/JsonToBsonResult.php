<?php
namespace App\Modules\Text\Json\Operations\JsonToBson\DTO;

class JsonToBsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $schemaContent,

        public readonly array $errors=[]

    ) {}

}