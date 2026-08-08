<?php

namespace App\Modules\Text\Json\Operations\BsonToJson\DTO;

class BsonToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }
}