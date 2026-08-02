<?php

namespace App\Modules\Text\Json\Operations\JsonToAvro\DTO;

class JsonToAvroRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}