<?php

namespace App\Modules\Text\Json\Operations\CsvToJson\Services;

use App\Modules\Text\Json\Operations\CsvToJson\CsvToJsonOperation;
use App\Modules\Text\Json\Operations\CsvToJson\DTO\CsvToJsonRequest;
use App\Modules\Text\Json\Operations\CsvToJson\DTO\CsvToJsonResult;

class CsvToJsonService
{
    private CsvToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new CsvToJsonOperation();
    }

    public function convert(
    CsvToJsonRequest $request
): CsvToJsonResult
{
    return

        $this->operation

            ->execute($request);
}
}