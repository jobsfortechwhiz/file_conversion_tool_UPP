<?php

namespace App\Modules\Text\Json\Operations\JsonToPhp\Services;

use App\Modules\Text\Json\Operations\JsonToPhp\JsonToPhpOperation;
use App\Modules\Text\Json\Operations\JsonToPhp\DTO\JsonToPhpRequest;
use App\Modules\Text\Json\Operations\JsonToPhp\DTO\JsonToPhpResult;

class JsonToPhpService
{
    public function __construct(
        private JsonToPhpOperation $operation
    ) {}

    public function convert(
        JsonToPhpRequest $request
    ): JsonToPhpResult {
        return $this->operation->execute($request);
    }
}