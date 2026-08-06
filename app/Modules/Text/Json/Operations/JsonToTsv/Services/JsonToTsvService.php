<?php

namespace App\Modules\Text\Json\Operations\JsonToTsv\Services;

use App\Modules\Text\Json\Operations\JsonToTsv\JsonToTsvOperation;
use App\Modules\Text\Json\Operations\JsonToTsv\DTO\JsonToTsvRequest;
use App\Modules\Text\Json\Operations\JsonToTsv\DTO\JsonToTsvResult;

class JsonToTsvService
{
    private JsonToTsvOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToTsvOperation();
    }

    public function convert(
        JsonToTsvRequest $request
    ): JsonToTsvResult
    {
        return $this->operation->execute($request);
    }
}