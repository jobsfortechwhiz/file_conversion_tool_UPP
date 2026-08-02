<?php
namespace App\Modules\Text\Json\Operations\AvroToJson\DTO;

class AvroToJsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $jsonContent,

        public readonly array $errors = []

    ) {}

}