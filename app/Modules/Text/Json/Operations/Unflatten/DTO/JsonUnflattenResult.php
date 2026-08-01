<?php

namespace App\Modules\Text\Json\Operations\Unflatten\DTO;

class JsonUnflattenResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $unflattenedContent,
        public readonly array $errors=[]
    ) {}
}