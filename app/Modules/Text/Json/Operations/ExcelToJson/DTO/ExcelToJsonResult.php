<?php

namespace App\Modules\Text\Json\Operations\ExcelToJson\DTO;

class ExcelToJsonResult
{
    public function __construct(

        public bool $success,

        public string $jsonContent,

        public array $errors=[]

    ){}
}