<?php

namespace App\Modules\Text\Json\Operations\PythonToJson\DTO;

class PythonToJsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $jsonContent,

        public readonly array $errors = []

    ) {}

}