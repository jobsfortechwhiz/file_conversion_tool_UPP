<?php

namespace App\Modules\Text\Json\Operations\SortKeys\DTO;

class JsonSortKeysResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $sortedContent,
        public readonly array $errors = []
    ) {}
}