<?php

namespace App\Modules\Text\Json\Operations\Unflatten\Services;

use App\Modules\Text\Json\Operations\Unflatten\DTO\JsonUnflattenRequest;
use App\Modules\Text\Json\Operations\Unflatten\DTO\JsonUnflattenResult;
use App\Modules\Text\Json\Operations\Unflatten\JsonUnflattenOperation;

class JsonUnflattenService
{
    private JsonUnflattenOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonUnflattenOperation();
    }

   public function Unflatten(
    JsonUnflattenRequest $request
): JsonUnflattenResult
{
    return $this->operation->execute($request);
}
}