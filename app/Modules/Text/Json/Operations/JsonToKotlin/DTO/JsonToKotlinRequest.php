<?php

namespace App\Modules\Text\Json\Operations\JsonToKotlin\DTO;

class JsonToKotlinRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}