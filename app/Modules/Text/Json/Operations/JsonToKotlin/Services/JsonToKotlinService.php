<?php

namespace App\Modules\Text\Json\Operations\JsonToKotlin\Services;

use App\Modules\Text\Json\Operations\JsonToKotlin\JsonToKotlinOperation;
use App\Modules\Text\Json\Operations\JsonToKotlin\DTO\JsonToKotlinRequest;
use App\Modules\Text\Json\Operations\JsonToKotlin\DTO\JsonToKotlinResult;

class JsonToKotlinService
{
    public function __construct(
        private JsonToKotlinOperation $operation
    ) {}

    public function convert(
        JsonToKotlinRequest $request
    ): JsonToKotlinResult {
        return $this->operation->execute($request);
    }
}