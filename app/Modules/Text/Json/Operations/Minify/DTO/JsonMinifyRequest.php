<?php

namespace App\Modules\Text\Json\Operations\Minify\DTO;

class JsonMinifyRequest
{
   public function __construct(
    public readonly string $content
) {}
}