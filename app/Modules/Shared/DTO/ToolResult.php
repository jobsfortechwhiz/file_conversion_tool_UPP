<?php

class ToolResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $content,
        public readonly array $errors = [],
        public readonly array $meta = []
    ){}
}