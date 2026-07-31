<?php

namespace App\Modules\Text\Json\Operations\Validate\DTO;

class JsonValidateResult
{
 public function __construct(
         public readonly bool $success,
        public readonly bool $isValid,
        public readonly array $errors = []
    ) {
    }
}