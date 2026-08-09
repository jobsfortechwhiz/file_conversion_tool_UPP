<?php

namespace App\Modules\Text\Json\Operations\GoToJson\Services;

use App\Modules\Text\Json\Operations\GoToJson\GoToJsonOperation;
use App\Modules\Text\Json\Operations\GoToJson\DTO\GoToJsonRequest;
use App\Modules\Text\Json\Operations\GoToJson\DTO\GoToJsonResult;

class GoToJsonService
{
    public function __construct(
        private GoToJsonOperation $operation
    ) {}

    public function convert(
        GoToJsonRequest $request
    ): GoToJsonResult {
        return $this->operation->execute($request);
    }
}