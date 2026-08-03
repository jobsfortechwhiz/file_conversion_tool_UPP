<?php

namespace App\Modules\Text\Json\Operations\JsonToProperties\DTO;

class JsonToPropertiesRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}