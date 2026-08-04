<?php

namespace App\Modules\Text\Json\Operations\HclToJson\DTO;

class HclToJsonRequest
{
    public function __construct(

        public readonly string $content

    ) {}
}