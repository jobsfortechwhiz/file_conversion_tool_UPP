<?php

namespace App\Modules\Text\Json\Operations\JsonToAvro\Services;

use App\Modules\Text\Json\Operations\JsonToAvro\JsonToAvroOperation;
use App\Modules\Text\Json\Operations\JsonToAvro\DTO\JsonToAvroRequest;
use App\Modules\Text\Json\Operations\JsonToAvro\DTO\JsonToAvroResult;

class JsonToAvroService
{
    private JsonToAvroOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToAvroOperation();
    }

    public function convert(
        JsonToAvroRequest $request
    ): JsonToAvroResult
    {
        return $this->operation->execute($request);
    }
}