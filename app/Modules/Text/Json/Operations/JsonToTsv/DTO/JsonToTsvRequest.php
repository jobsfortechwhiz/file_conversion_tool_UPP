<?php

namespace App\Modules\Text\Json\Operations\JsonToTsv\DTO;

class JsonToTsvRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}