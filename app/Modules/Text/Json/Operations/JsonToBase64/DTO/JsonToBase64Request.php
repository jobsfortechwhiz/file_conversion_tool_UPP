<?php

namespace App\Modules\Text\Json\Operations\JsonToBase64\DTO;

class JsonToBase64Request
{
    public function __construct(
        public readonly string $content
    ) {}
}