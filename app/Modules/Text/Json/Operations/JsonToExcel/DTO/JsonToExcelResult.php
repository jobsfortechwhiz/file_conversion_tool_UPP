<?php

namespace App\Modules\Text\Json\Operations\JsonToExcel\DTO;

class JsonToExcelResult
{
    public function __construct(

        public bool $success,

        public string $excelContent,

        public array $errors=[]

    ){}
}