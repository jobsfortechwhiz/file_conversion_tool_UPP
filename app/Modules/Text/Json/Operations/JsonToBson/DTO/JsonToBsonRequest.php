<?php

namespace App\Modules\Text\Json\Operations\JsonToBson\DTO;

class JsonToBsonRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}