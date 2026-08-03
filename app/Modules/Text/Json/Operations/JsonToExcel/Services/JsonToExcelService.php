<?php

namespace App\Modules\Text\Json\Operations\JsonToExcel\Services;

use App\Modules\Text\Json\Operations\JsonToExcel\JsonToExcelOperation;
use App\Modules\Text\Json\Operations\JsonToExcel\DTO\JsonToExcelRequest;
use App\Modules\Text\Json\Operations\JsonToExcel\DTO\JsonToExcelResult;

class JsonToExcelService
{
    private JsonToExcelOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToExcelOperation();
    }

    public function convert(
        JsonToExcelRequest $request
    ): JsonToExcelResult
    {
        return $this->operation->execute($request);
    }
}