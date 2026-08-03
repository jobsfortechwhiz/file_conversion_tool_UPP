<?php

namespace App\Modules\Text\Json\Operations\ExcelToJson\Services;

use App\Modules\Text\Json\Operations\ExcelToJson\ExcelToJsonOperation;
use App\Modules\Text\Json\Operations\ExcelToJson\DTO\ExcelToJsonRequest;
use App\Modules\Text\Json\Operations\ExcelToJson\DTO\ExcelToJsonResult;

class ExcelToJsonService
{
    private ExcelToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new ExcelToJsonOperation();
    }

    public function convert(
        ExcelToJsonRequest $request
    ): ExcelToJsonResult
    {
        return $this->operation->execute($request);
    }
}