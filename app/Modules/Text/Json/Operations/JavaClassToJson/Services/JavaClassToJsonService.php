<?php

namespace App\Modules\Text\Json\Operations\JavaClassToJson\Services;

use App\Modules\Text\Json\Operations\JavaClassToJson\JavaClassToJsonOperation;
use App\Modules\Text\Json\Operations\JavaClassToJson\DTO\JavaClassToJsonRequest;
use App\Modules\Text\Json\Operations\JavaClassToJson\DTO\JavaClassToJsonResult;

class JavaClassToJsonService
{
    private JavaClassToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new JavaClassToJsonOperation();
    }

    public function convert(
        JavaClassToJsonRequest $request
    ): JavaClassToJsonResult
    {
        return $this->operation->execute($request);
    }
}