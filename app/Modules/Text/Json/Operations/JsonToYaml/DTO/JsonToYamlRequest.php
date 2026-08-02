<?php

namespace App\Modules\Text\Json\Operations\JsonToYaml\DTO;

class JsonToYamlRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}