<?php

namespace App\Modules\Text\Json\Operations\JsonToJavaScript\DTO;

class JsonToJavaScriptRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}