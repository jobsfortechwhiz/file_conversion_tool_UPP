<?php

namespace App\Modules\Text\Json\Operations\JsonToHcl\DTO;

class JsonToHclRequest
{
    public function __construct(

        public readonly string $content

    ) {
    }
}