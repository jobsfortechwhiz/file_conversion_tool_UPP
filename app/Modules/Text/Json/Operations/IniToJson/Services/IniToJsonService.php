<?php

namespace App\Modules\Text\Json\Operations\IniToJson\Services;

use App\Modules\Text\Json\Operations\IniToJson\IniToJsonOperation;
use App\Modules\Text\Json\Operations\IniToJson\DTO\IniToJsonRequest;
use App\Modules\Text\Json\Operations\IniToJson\DTO\IniToJsonResult;

class IniToJsonService
{
    private IniToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new IniToJsonOperation();
    }

    public function convert(
        IniToJsonRequest $request
    ): IniToJsonResult
    {
        return $this->operation->execute($request);
    }
}