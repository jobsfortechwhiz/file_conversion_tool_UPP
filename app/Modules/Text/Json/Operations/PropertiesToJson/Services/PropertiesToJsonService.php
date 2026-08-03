<?php

namespace App\Modules\Text\Json\Operations\PropertiesToJson\Services;

use App\Modules\Text\Json\Operations\PropertiesToJson\PropertiesToJsonOperation;
use App\Modules\Text\Json\Operations\PropertiesToJson\DTO\PropertiesToJsonRequest;
use App\Modules\Text\Json\Operations\PropertiesToJson\DTO\PropertiesToJsonResult;

class PropertiesToJsonService
{
    private PropertiesToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new PropertiesToJsonOperation();
    }

    public function convert(
        PropertiesToJsonRequest $request
    ): PropertiesToJsonResult
    {
        return $this->operation->execute($request);
    }
}