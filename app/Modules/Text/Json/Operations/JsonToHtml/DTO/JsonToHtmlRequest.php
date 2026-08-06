<?php

namespace App\Modules\Text\Json\Operations\JsonToHtml\DTO;

class JsonToHtmlRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}