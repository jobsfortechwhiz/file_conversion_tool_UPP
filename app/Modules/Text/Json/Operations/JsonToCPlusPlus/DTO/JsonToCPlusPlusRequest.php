<?php

namespace App\Modules\Text\Json\Operations\JsonToCPlusPlus\DTO;

class JsonToCPlusPlusRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}