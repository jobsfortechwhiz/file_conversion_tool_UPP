<?php

namespace App\Modules\Text\Json\Operations\KotlinToJson\DTO;

class KotlinToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}