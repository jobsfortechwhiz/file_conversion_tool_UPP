<?php

namespace App\Modules\Text\Json\Operations\Flatten\DTO;

class JsonFlattenRequest
{
    public function __construct(

        public readonly string $content

    ) {}

}