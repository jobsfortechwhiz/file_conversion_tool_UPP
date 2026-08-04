<?php

namespace App\Modules\Text\Json\Operations\GraphqlToJson\DTO;

class GraphqlToJsonRequest
{
    public function __construct(

        public readonly string $content

    ) {}
}