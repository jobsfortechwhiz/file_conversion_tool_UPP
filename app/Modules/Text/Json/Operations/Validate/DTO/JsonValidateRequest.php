<?php

namespace App\Modules\Text\Json\Operations\Validate\DTO;

class JsonValidateRequest
{
   public function __construct(
    public readonly string $content
) {}
}