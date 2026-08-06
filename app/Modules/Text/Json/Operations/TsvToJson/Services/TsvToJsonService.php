<?php

namespace App\Modules\Text\Json\Operations\TsvToJson\Services;

use App\Modules\Text\Json\Operations\TsvToJson\TsvToJsonOperation;
use App\Modules\Text\Json\Operations\TsvToJson\DTO\TsvToJsonRequest;
use App\Modules\Text\Json\Operations\TsvToJson\DTO\TsvToJsonResult;

class TsvToJsonService
{
    private TsvToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new TsvToJsonOperation();
    }

    public function convert(
    TsvToJsonRequest $request
): TsvToJsonResult
{
    return

        $this->operation

            ->execute($request);
}
}