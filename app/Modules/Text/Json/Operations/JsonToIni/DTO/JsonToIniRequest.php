<?php

namespace App\Modules\Text\Json\Operations\JsonToIni\DTO;

class JsonToIniRequest
{
    public function __construct(

        public readonly string $content

    ){}

}