<?php

namespace App\Modules\Text\Json\Operations\CsvToSql\DTO;

class CsvToSqlResult
{
    public function __construct(
        public bool $success,
        public string $sqlContent,
        public array $errors = []
    ) {}
}