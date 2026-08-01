<?php

namespace App\Modules\Text\Json\Operations\JsonDiff\DTO;

class JsonDiffResult
{
    public function __construct(

        public readonly bool $success,

        public readonly array $differences = [],

        public readonly array $summary = [],

        public readonly array $errors = []

    ) {}

}