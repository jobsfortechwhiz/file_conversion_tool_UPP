<?php

namespace App\Modules\Text\Json\Operations\JsonToExcel\DTO;

class JsonToExcelRequest
{
    public function __construct(

        public readonly string $content

    ){}
}