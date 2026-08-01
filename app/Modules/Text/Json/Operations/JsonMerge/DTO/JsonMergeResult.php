<?php

namespace App\Modules\Text\Json\Operations\JsonMerge\DTO;
class JsonMergeResult
{
    public function __construct(

     public readonly bool $success,

        public readonly string $mergedContent = '',

        public readonly array $summary = [],

        public readonly array $errors = []



    ) {}

}