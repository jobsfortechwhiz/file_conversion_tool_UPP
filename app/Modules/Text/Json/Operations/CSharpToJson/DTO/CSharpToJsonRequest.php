<?php

namespace App\Modules\Text\Json\Operations\CSharpToJson\DTO;

class CSharpToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}