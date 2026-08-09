<?php

namespace App\Modules\Text\Json\Operations\CPlusPlusToJson\DTO;

class CPlusPlusToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {
    }

    public function getContent(): string
    {
        return $this->content;
    }
}