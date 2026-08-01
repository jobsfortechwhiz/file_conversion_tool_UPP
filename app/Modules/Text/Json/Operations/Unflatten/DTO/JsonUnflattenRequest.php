<?php

namespace App\Modules\Text\Json\Operations\Unflatten\DTO;

class JsonUnflattenRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}