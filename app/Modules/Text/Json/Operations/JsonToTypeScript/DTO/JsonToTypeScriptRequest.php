<?php

namespace App\Modules\Text\Json\Operations\JsonToTypeScript\DTO;

class JsonToTypeScriptRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}