<?php

namespace App\Modules\Text\Json\Operations\IniToJson\DTO;

class IniToJsonRequest
{

    public function __construct(

        public readonly string $content

    ){}

}