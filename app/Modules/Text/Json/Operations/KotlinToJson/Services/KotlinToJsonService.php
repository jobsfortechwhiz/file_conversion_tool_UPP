<?php

namespace App\Modules\Text\Json\Operations\KotlinToJson\Services;

use App\Modules\Text\Json\Operations\KotlinToJson\KotlinToJsonOperation;
use App\Modules\Text\Json\Operations\KotlinToJson\DTO\KotlinToJsonRequest;
use App\Modules\Text\Json\Operations\KotlinToJson\DTO\KotlinToJsonResult;

class KotlinToJsonService
{
    public function __construct(
        private KotlinToJsonOperation $operation
    ) {}

    public function convert(
        KotlinToJsonRequest $request
    ): KotlinToJsonResult {
        return $this->operation->execute($request);
    }
}