<?php

namespace App\Modules\Text\Json\Operations\PhpToJson\DTO;

class PhpToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}