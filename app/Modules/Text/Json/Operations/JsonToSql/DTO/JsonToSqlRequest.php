<?php

namespace App\Modules\Text\Json\Operations\JsonToSql\DTO;

class JsonToSqlRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}