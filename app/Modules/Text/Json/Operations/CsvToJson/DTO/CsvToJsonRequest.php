<?php

namespace App\Modules\Text\Json\Operations\CsvToJson\DTO;

class CsvToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}