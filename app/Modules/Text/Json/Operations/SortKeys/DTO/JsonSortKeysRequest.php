<?php

namespace App\Modules\Text\Json\Operations\SortKeys\DTO;

class JsonSortKeysRequest
{
    public function __construct(
        public readonly string $content,
        public readonly int $indent = 4
    ) {
    }
}