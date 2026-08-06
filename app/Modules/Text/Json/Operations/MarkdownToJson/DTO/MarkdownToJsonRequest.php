<?php

namespace App\Modules\Text\Json\Operations\MarkdownToJson\DTO;

class MarkdownToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}