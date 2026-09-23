<?php

namespace App\Modules\Text\Json\Operations\CsvToSql\DTO;

class CsvToSqlRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}