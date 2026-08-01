<?php

namespace App\Modules\Text\Json\Operations\JsonPatch\DTO;
class JsonPatchResult
{
    public function __construct(

        public readonly bool $success,
    public readonly array $patch,
    public readonly array $summary = [],
    public readonly array $errors = []

    ) {}

}