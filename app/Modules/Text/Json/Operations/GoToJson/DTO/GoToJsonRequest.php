<?php

namespace App\Modules\Text\Json\Operations\GoToJson\DTO;

class GoToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}