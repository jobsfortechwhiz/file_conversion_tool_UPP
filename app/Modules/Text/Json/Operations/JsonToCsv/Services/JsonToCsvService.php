<?php

namespace App\Modules\Text\Json\Operations\JsonToCsv\Services;

use App\Modules\Text\Json\Operations\JsonToCsv\JsonToCsvOperation;
use App\Modules\Text\Json\Operations\JsonToCsv\DTO\JsonToCsvRequest;
use App\Modules\Text\Json\Operations\JsonToCsv\DTO\JsonToCsvResult;

class JsonToCsvService
{
    private JsonToCsvOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToCsvOperation();
    }

    public function convert(
        JsonToCsvRequest $request
    ): JsonToCsvResult
    {
        return $this->operation->execute($request);
    }
}