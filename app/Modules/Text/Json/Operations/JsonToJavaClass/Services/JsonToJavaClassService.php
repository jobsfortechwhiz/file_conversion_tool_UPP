<?php

namespace App\Modules\Text\Json\Operations\JsonToJavaClass\Services;

use App\Modules\Text\Json\Operations\JsonToJavaClass\JsonToJavaClassOperation;
use App\Modules\Text\Json\Operations\JsonToJavaClass\DTO\JsonToJavaClassRequest;
use App\Modules\Text\Json\Operations\JsonToJavaClass\DTO\JsonToJavaClassResult;

class JsonToJavaClassService
{
    private JsonToJavaClassOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToJavaClassOperation();
    }

    public function convert(
        JsonToJavaClassRequest $request
    ): JsonToJavaClassResult
    {
        return $this->operation->execute($request);
    }
}