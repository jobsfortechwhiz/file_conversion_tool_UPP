<?php

namespace App\Modules\Text\Json\Operations\XmlToJson\DTO;

class XmlToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}