<?php
namespace App\Modules\Text\Json\Operations\ExcelToJson\DTO;

class ExcelToJsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $jsonContent,

        public readonly array $errors = []

    ) {}

}