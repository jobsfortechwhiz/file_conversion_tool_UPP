<?php

namespace App\Modules\Text\Json\Operations\JsonToPython\DTO;

class JsonToPythonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}