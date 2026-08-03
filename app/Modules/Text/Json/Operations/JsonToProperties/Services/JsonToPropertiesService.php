<?php

namespace App\Modules\Text\Json\Operations\JsonToProperties\Services;

use App\Modules\Text\Json\Operations\JsonToProperties\JsonToPropertiesOperation;
use App\Modules\Text\Json\Operations\JsonToProperties\DTO\JsonToPropertiesRequest;
use App\Modules\Text\Json\Operations\JsonToProperties\DTO\JsonToPropertiesResult;

class JsonToPropertiesService
{
    private JsonToPropertiesOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToPropertiesOperation();
    }

    public function convert(
        JsonToPropertiesRequest $request
    ): JsonToPropertiesResult
    {
        return $this->operation->execute($request);
    }
}