<?php

namespace App\Modules\Text\Json\Operations\HclToJson\Services;

use App\Modules\Text\Json\Operations\HclToJson\HclToJsonOperation;
use App\Modules\Text\Json\Operations\HclToJson\DTO\HclToJsonRequest;
use App\Modules\Text\Json\Operations\HclToJson\DTO\HclToJsonResult;

class HclToJsonService
{
    private HclToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new HclToJsonOperation();
    }

    public function convert(
        HclToJsonRequest $request
    ): HclToJsonResult
    {
        return $this->operation->execute($request);
    }
}