<?php

namespace App\Modules\Text\Json\Operations\JsonMergePatch\DTO;
class JsonMergePatchRequest
{
    public function __construct(
        public readonly string $leftContent,
        public readonly string $rightContent
    ) {}
}