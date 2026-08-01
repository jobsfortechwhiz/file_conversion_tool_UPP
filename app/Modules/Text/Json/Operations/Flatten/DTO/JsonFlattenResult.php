<?php

namespace App\Modules\Text\Json\Operations\Flatten\DTO;

class JsonFlattenResult
{
    public function __construct(

        public readonly bool $success,

        public readonly string $flattenedContent,

        public readonly array $errors=[]

    ) {}

}