<?php

namespace App\Modules\Text\Json\Operations\RemoveDuplicateKeys\DTO;

class JsonRemoveDuplicateKeysResult
{
    public function __construct(
        public readonly bool $success,
        public readonly string $cleanedContent,
        public readonly array $errors = []
    ) {
    }
}