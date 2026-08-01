<?php

namespace App\Modules\Text\Json\Operations\JsonToCsv\DTO;

class JsonToCsvRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}