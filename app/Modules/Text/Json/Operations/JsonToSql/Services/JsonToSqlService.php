<?php

namespace App\Modules\Text\Json\Operations\JsonToSql\Services;

use App\Modules\Text\Json\Operations\JsonToSql\JsonToSqlOperation;
use App\Modules\Text\Json\Operations\JsonToSql\DTO\JsonToSqlRequest;
use App\Modules\Text\Json\Operations\JsonToSql\DTO\JsonToSqlResult;

class JsonToSqlService
{
    private JsonToSqlOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToSqlOperation();
    }

    public function convert(
        JsonToSqlRequest $request
    ): JsonToSqlResult
    {
        return $this->operation->execute($request);
    }
}