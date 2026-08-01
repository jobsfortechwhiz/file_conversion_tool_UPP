<?php

namespace App\Modules\Text\Json\Operations\JsonMerge\DTO;
class JsonMergeRequest
{
    public function __construct(
        public readonly string $leftContent,
        public readonly string $rightContent
    ) {}
}