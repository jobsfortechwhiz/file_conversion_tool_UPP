<?php

namespace App\Modules\Text\Json\Operations\Format\Services;

use App\Modules\Text\Json\Operations\Format\DTO\JsonFormatRequest;
use App\Modules\Text\Json\Operations\Format\DTO\JsonFormatResult;
use App\Modules\Text\Json\Operations\Format\JsonFormatOperation;

class JsonFormatService
{
    private JsonFormatOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonFormatOperation();
    }

    public function format(JsonFormatRequest $request): JsonFormatResult
    {
        return $this->operation->execute($request);
    }
}