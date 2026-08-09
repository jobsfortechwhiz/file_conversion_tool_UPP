<?php

namespace App\Modules\Text\Json\Operations\JsonToGo\Services;

use App\Modules\Text\Json\Operations\JsonToGo\JsonToGoOperation;
use App\Modules\Text\Json\Operations\JsonToGo\DTO\JsonToGoRequest;
use App\Modules\Text\Json\Operations\JsonToGo\DTO\JsonToGoResult;

class JsonToGoService
{
    private JsonToGoOperation $operation;

    public function __construct(
        JsonToGoOperation $operation
    ) {
        $this->operation = $operation;
    }

    public function convert(
        JsonToGoRequest $request
    ): JsonToGoResult {
        return $this->operation->execute($request);
    }
}