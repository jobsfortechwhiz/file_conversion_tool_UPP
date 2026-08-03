<?php

namespace App\Modules\Text\Json\Operations\GraphQLToJson\DTO;

class GraphQLToJsonRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}