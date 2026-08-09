<?php

namespace App\Modules\Text\Json\Operations\JsonToCPlusPlus\Services;

use App\Modules\Text\Json\Operations\JsonToCPlusPlus\JsonToCPlusPlusOperation;
use App\Modules\Text\Json\Operations\JsonToCPlusPlus\DTO\JsonToCPlusPlusRequest;
use App\Modules\Text\Json\Operations\JsonToCPlusPlus\DTO\JsonToCPlusPlusResult;

class JsonToCPlusPlusService
{
    public function __construct(
        private JsonToCPlusPlusOperation $operation
    ) {}

    public function convert(
        JsonToCPlusPlusRequest $request
    ): JsonToCPlusPlusResult {
        return $this->operation->execute($request);
    }
}