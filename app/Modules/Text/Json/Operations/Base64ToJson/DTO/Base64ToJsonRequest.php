<?php

namespace App\Modules\Text\Json\Operations\Base64ToJson\DTO;

class Base64ToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}