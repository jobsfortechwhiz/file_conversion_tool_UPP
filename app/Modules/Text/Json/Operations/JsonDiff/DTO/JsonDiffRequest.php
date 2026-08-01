<?php

namespace App\Modules\Text\Json\Operations\JsonDiff\DTO;

class JsonDiffRequest
{
    public function __construct(
        public readonly string $leftContent,
        public readonly string $rightContent
    ) {}
}