<?php
namespace App\Modules\Text\Json\Operations\JsonPatch\DTO;


class JsonPatchRequest
{
    public function __construct(
        public readonly string $leftContent,
        public readonly string $rightContent
    ) {}
}