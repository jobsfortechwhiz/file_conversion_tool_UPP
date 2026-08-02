<?php

namespace App\Modules\Text\Json\Operations\JsonToXml\DTO;

class JsonToXmlRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}