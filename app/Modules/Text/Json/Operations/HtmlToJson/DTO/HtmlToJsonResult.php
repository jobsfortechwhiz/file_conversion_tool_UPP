<?php

namespace App\Modules\Text\Json\Operations\HtmlToJson\DTO;

class HtmlToJsonResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $jsonContent,

        public readonly array $errors=[]

    ) {}
}