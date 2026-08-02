<?php

namespace App\Modules\Text\Json\Operations\AvroToJson\Services;

use App\Modules\Text\Json\Operations\AvroToJson\AvroToJsonOperation;
use App\Modules\Text\Json\Operations\AvroToJson\DTO\AvroToJsonRequest;
use App\Modules\Text\Json\Operations\AvroToJson\DTO\AvroToJsonResult;

class AvroToJsonService
{
    private AvroToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new AvroToJsonOperation();
    }

    public function convert(
        AvroToJsonRequest $request
    ): AvroToJsonResult
    {
        return $this->operation->execute($request);
    }
}