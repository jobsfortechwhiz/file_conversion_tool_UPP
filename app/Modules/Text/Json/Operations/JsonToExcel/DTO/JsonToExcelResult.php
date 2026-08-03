<?php
namespace App\Modules\Text\Json\Operations\JsonToExcel\DTO;

class JsonToExcelResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $schemaContent,

        public readonly array $errors=[]

    ) {}

}