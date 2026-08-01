<?php
namespace App\Modules\Text\Json\Operations\JsonToCsv\DTO;

class JsonToCsvResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $csvContent,

        public readonly array $errors=[]

    ) {}

}