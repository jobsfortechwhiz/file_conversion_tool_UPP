<?php

namespace App\Modules\Text\Json\Operations\TsvToJson\DTO;

class TsvToJsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $jsonContent,

        public readonly array $errors=[]

    ) {}
}