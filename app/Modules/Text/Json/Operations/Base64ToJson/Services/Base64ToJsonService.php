<?php

namespace App\Modules\Text\Json\Operations\Base64ToJson\Services;

use App\Modules\Text\Json\Operations\Base64ToJson\Base64ToJsonOperation;
use App\Modules\Text\Json\Operations\Base64ToJson\DTO\Base64ToJsonRequest;
use App\Modules\Text\Json\Operations\Base64ToJson\DTO\Base64ToJsonResult;

class Base64ToJsonService
{
    private Base64ToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new Base64ToJsonOperation();
    }

    public function convert(
        Base64ToJsonRequest $request
    ): Base64ToJsonResult
    {
        return $this->operation->execute($request);
    }
}