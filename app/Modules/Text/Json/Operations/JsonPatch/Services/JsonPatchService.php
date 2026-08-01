<?php

namespace App\Modules\Text\Json\Operations\JsonPatch\Services;

use App\Modules\Text\Json\Operations\JsonPatch\JsonPatchOperation;
use App\Modules\Text\Json\Operations\JsonPatch\DTO\JsonPatchRequest;
use App\Modules\Text\Json\Operations\JsonPatch\DTO\JsonPatchResult;

class JsonPatchService
{
    private JsonPatchOperation $operation;

    public function __construct()
    {
        $this->operation =

            new JsonPatchOperation();
    }

    public function generate(
    JsonPatchRequest $request
): JsonPatchResult
{
    return $this->operation->execute($request);
}
}