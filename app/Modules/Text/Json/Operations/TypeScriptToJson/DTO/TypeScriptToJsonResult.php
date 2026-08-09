<?php

namespace App\Modules\Text\Json\Operations\TypeScriptToJson\DTO;

class TypeScriptToJsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $jsonContent,

        public readonly array $errors = []

    ) {}

}