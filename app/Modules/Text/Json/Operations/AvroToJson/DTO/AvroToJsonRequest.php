<?php

namespace App\Modules\Text\Json\Operations\AvroToJson\DTO;

class AvroToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}