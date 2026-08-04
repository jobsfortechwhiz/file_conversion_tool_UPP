<?php

namespace App\Modules\Text\Json\Operations\JsonToHcl\DTO;

class JsonToHclResult
{
    public function __construct(

        public bool $success,

        public string $hclContent,

        public array $errors=[]

    ) {
    }
}