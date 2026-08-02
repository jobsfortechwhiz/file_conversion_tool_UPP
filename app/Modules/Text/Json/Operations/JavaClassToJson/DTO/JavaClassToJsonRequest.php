<?php

namespace App\Modules\Text\Json\Operations\JavaClassToJson\DTO;

class JavaClassToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}