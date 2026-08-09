<?php

namespace App\Modules\Text\Json\Operations\PythonToJson\DTO;

class PythonToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}