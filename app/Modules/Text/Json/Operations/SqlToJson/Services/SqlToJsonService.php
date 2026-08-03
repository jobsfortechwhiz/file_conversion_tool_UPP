<?php

namespace App\Modules\Text\Json\Operations\SqlToJson\Services;

use App\Modules\Text\Json\Operations\SqlToJson\SqlToJsonOperation;
use App\Modules\Text\Json\Operations\SqlToJson\DTO\SqlToJsonRequest;
use App\Modules\Text\Json\Operations\SqlToJson\DTO\SqlToJsonResult;

class SqlToJsonService
{
    private SqlToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new SqlToJsonOperation();
    }

    public function convert(
        SqlToJsonRequest $request
    ): SqlToJsonResult
    {
        return $this->operation->execute($request);
    }
}