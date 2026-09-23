<?php

namespace App\Modules\Text\Json\Operations\SqlToCsv\DTO;

class SqlToCsvResult
{
    public function __construct(
        public bool $success,
        public string $csvContent,
        public array $errors = []
    ) {}
}