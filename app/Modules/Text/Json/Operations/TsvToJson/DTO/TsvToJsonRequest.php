<?php

namespace App\Modules\Text\Json\Operations\TsvToJson\DTO;

class TsvToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}