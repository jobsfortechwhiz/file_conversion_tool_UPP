<?php

namespace App\Modules\Text\Json\Operations\RemoveDuplicateKeys\DTO;

class JsonRemoveDuplicateKeysRequest
{
    public function __construct(
        public readonly string $content,
        public readonly int $indent = 4
    ) {
    }
}