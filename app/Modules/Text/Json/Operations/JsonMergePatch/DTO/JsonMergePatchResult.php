<?php

namespace App\Modules\Text\Json\Operations\JsonMergePatch\DTO;
class JsonMergePatchResult
{
    public function __construct(

         public readonly bool $success,

        public readonly array $patch,

        public readonly array $summary,

        public readonly array $errors = []
    ) {}

}