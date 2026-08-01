<?php

namespace App\Modules\Text\Json\Operations\JsonDiff\Services;

use App\Modules\Text\Json\Operations\JsonDiff\JsonDiffOperation;
use App\Modules\Text\Json\Operations\JsonDiff\DTO\JsonDiffRequest;
use App\Modules\Text\Json\Operations\JsonDiff\DTO\JsonDiffResult;

class JsonDiffService
{
    private JsonDiffOperation $operation;

    public function __construct()
    {
        $this->operation =

            new JsonDiffOperation();
    }

    public function compare(
        JsonDiffRequest $request
    ): JsonDiffResult
    {
        return $this->operation->execute($request);
    }
}