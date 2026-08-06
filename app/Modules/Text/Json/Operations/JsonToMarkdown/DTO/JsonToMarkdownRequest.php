<?php

namespace App\Modules\Text\Json\Operations\JsonToMarkdown\DTO;

class JsonToMarkdownRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}