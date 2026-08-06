<?php

namespace App\Modules\Text\Json\Operations\HtmlToJson\DTO;

class HtmlToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}