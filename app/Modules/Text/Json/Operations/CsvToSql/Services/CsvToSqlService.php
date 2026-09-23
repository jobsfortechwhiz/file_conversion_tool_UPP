<?php

namespace App\Modules\Text\Json\Operations\CsvToSql\Services;

use App\Modules\Text\Json\Operations\CsvToSql\CsvToSqlOperation;
use App\Modules\Text\Json\Operations\CsvToSql\DTO\CsvToSqlRequest;
use App\Modules\Text\Json\Operations\CsvToSql\DTO\CsvToSqlResult;

class CsvToSqlService
{
    private CsvToSqlOperation $operation;

    public function __construct()
    {
        $this->operation =
            new CsvToSqlOperation();
    }

    public function convert(
        CsvToSqlRequest $request
    ): CsvToSqlResult {

        return $this->operation->execute(
            $request
        );
    }
}