<?php

namespace App\Modules\Text\Json\Operations\SqlToCsv\DTO;

class SqlToCsvRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}