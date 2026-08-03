<?php

namespace App\Modules\Text\Json\Operations\SqlToJson\DTO;

class SqlToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}