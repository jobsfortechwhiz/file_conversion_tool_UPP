<?php

namespace App\Modules\Text\Json\Operations\TsvToJson\DTO;

class TsvToJsonRequest
{
    public string $content = "";

    public function __construct(
        string $content = ""
    ){
        $this->content = $content;
    }
}