<?php

namespace App\Modules\Text\Json\Operations\HclToJson\DTO;

class HclToJsonResult
{
    public function __construct(

        public bool $success,

        public string $jsonContent,

        public array $errors=[]

    ) {}
}