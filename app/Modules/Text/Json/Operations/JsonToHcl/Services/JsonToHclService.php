<?php

namespace App\Modules\Text\Json\Operations\JsonToHcl\Services;

use App\Modules\Text\Json\Operations\JsonToHcl\JsonToHclOperation;
use App\Modules\Text\Json\Operations\JsonToHcl\DTO\JsonToHclRequest;
use App\Modules\Text\Json\Operations\JsonToHcl\DTO\JsonToHclResult;

class JsonToHclService
{
    private JsonToHclOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToHclOperation();
    }

    public function convert(
        JsonToHclRequest $request
    ): JsonToHclResult
    {
        return $this->operation->execute($request);
    }
}