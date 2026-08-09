<?php

namespace App\Modules\Text\Json\Operations\JavaScriptToJson\DTO;

class JavaScriptToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}