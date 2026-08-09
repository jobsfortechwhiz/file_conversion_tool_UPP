<?php

namespace App\Modules\Text\Json\Operations\CSharpToJson\DTO;

class CSharpToJsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $jsonContent,

        public readonly array $errors = []

    ) {}

}