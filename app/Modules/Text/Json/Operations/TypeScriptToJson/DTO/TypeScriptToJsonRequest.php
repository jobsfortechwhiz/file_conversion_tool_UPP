<?php

namespace App\Modules\Text\Json\Operations\TypeScriptToJson\DTO;

class TypeScriptToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}