<?php

namespace App\Modules\Text\Json\Operations\ExcelToJson\DTO;

class ExcelToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}