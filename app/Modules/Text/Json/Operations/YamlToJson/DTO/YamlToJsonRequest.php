<?php

namespace App\Modules\Text\Json\Operations\YamlToJson\DTO;

class YamlToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}