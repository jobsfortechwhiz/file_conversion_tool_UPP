<?php

namespace App\Modules\Text\Json\Operations\JsonToIni\Services;

use App\Modules\Text\Json\Operations\JsonToIni\JsonToIniOperation;
use App\Modules\Text\Json\Operations\JsonToIni\DTO\JsonToIniRequest;
use App\Modules\Text\Json\Operations\JsonToIni\DTO\JsonToIniResult;

class JsonToIniService
{
    private JsonToIniOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToIniOperation();
    }

    public function convert(
        JsonToIniRequest $request
    ): JsonToIniResult
    {
        return $this->operation->execute($request);
    }
}