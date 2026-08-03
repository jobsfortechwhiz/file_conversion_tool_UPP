<?php

namespace App\Modules\Text\Json\Operations\PropertiesToJson\DTO;

class PropertiesToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}