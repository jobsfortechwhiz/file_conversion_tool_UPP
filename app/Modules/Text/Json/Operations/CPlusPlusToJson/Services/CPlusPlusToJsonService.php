<?php

namespace App\Modules\Text\Json\Operations\CPlusPlusToJson\Services;

use App\Modules\Text\Json\Operations\CPlusPlusToJson\CPlusPlusToJsonOperation;
use App\Modules\Text\Json\Operations\CPlusPlusToJson\DTO\CPlusPlusToJsonRequest;
use App\Modules\Text\Json\Operations\CPlusPlusToJson\DTO\CPlusPlusToJsonResult;

class CPlusPlusToJsonService
{
    public function __construct(
        private CPlusPlusToJsonOperation $operation
    ) {}

    public function convert(
        CPlusPlusToJsonRequest $request
    ): CPlusPlusToJsonResult {
        return $this->operation->execute($request);
    }
}