<?php

namespace App\Modules\Text\Json\Operations\JsonToGraphql\DTO;

class JsonToGraphqlRequest
{
    public function __construct(

        public readonly string $content

    ) {
    }
}