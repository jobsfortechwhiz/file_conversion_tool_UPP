<?php

namespace App\Modules\Text\Json\Operations\JsonToJavaClass\DTO;

class JsonToJavaClassRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}