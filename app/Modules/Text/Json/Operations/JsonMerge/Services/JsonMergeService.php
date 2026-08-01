<?php

namespace App\Modules\Text\Json\Operations\JsonMerge\Services;

use App\Modules\Text\Json\Operations\JsonMerge\JsonMergeOperation;
use App\Modules\Text\Json\Operations\JsonMerge\DTO\JsonMergeRequest;
use App\Modules\Text\Json\Operations\JsonMerge\DTO\JsonMergeResult;

class JsonMergeService
{

    private JsonMergeOperation $operation;

    public function __construct()
    {

        $this->operation =

            new JsonMergeOperation();

    }

     public function merge(JsonMergeRequest $request): JsonMergeResult
    {
        return $this->operation->execute($request);
    }

}