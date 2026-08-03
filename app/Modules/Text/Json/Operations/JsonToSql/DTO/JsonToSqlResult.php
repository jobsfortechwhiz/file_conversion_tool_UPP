<?php
namespace App\Modules\Text\Json\Operations\JsonToSql\DTO;

class JsonToSqlResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $sqlContent,

        public readonly array $errors=[]

    ) {}

}