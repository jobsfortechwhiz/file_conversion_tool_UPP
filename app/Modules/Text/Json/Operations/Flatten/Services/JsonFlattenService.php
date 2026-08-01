<?php

namespace App\Modules\Text\Json\Operations\Flatten\Services;

use App\Modules\Text\Json\Operations\Flatten\DTO\JsonFlattenRequest;
use App\Modules\Text\Json\Operations\Flatten\DTO\JsonFlattenResult;
use App\Modules\Text\Json\Operations\Flatten\JsonFlattenOperation;

class JsonFlattenService
{
    private JsonFlattenOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonFlattenOperation();
    }

   public function flatten(
    JsonFlattenRequest $request
): JsonFlattenResult
{
    return $this->operation->execute($request);
}
}