<?php

namespace App\Modules\Text\Json\Operations\JsonToPhp\DTO;

class JsonToPhpRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}