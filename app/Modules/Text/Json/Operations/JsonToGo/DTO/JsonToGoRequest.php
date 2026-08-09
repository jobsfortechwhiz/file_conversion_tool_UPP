<?php

namespace App\Modules\Text\Json\Operations\JsonToGo\DTO;

class JsonToGoRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}