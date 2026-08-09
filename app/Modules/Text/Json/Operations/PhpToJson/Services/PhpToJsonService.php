<?php

namespace App\Modules\Text\Json\Operations\PhpToJson\Services;

use App\Modules\Text\Json\Operations\PhpToJson\PhpToJsonOperation;
use App\Modules\Text\Json\Operations\PhpToJson\DTO\PhpToJsonRequest;
use App\Modules\Text\Json\Operations\PhpToJson\DTO\PhpToJsonResult;

class PhpToJsonService
{
    public function __construct(
        private PhpToJsonOperation $operation
    ) {}

    public function convert(
        PhpToJsonRequest $request
    ): PhpToJsonResult {
        return $this->operation->execute($request);
    }
}