<?php

namespace App\Modules\Text\Json\Operations\SqlToCsv\Services;

use App\Modules\Text\Json\Operations\SqlToCsv\SqlToCsvOperation;
use App\Modules\Text\Json\Operations\SqlToCsv\DTO\SqlToCsvRequest;
use App\Modules\Text\Json\Operations\SqlToCsv\DTO\SqlToCsvResult;

class SqlToCsvService
{
    private SqlToCsvOperation $operation;

    public function __construct()
    {
        $this->operation =
            new SqlToCsvOperation();
    }

    public function convert(
        SqlToCsvRequest $request
    ): SqlToCsvResult {

        return $this->operation->execute(
            $request
        );
    }
}