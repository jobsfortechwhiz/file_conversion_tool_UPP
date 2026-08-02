<?php

namespace App\Modules\Text\Json\Operations\JavaClassToJson\DTO;

class JavaClassToJsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $jsonContent,

        public readonly array $errors = []

    ) {}

}