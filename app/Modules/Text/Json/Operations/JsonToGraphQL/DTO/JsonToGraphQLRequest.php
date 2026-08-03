<?php

namespace App\Modules\Text\Json\Operations\JsonToGraphQL\DTO;

class JsonToGraphQLRequest
{
    public function __construct(
        public readonly string $content
    ) {}
}