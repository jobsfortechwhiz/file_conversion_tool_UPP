<?php

namespace App\Modules\Text\Json\Operations\JsonToIni\DTO;

class JsonToIniResult
{

    public function __construct(

        public readonly bool $success,

        public readonly string $iniContent,

        public readonly array $errors=[]

    ){}

}