<?php

namespace App\Modules\Text\Json\Operations\YamlToJson\Services;

use App\Modules\Text\Json\Operations\YamlToJson\YamlToJsonOperation;
use App\Modules\Text\Json\Operations\YamlToJson\DTO\YamlToJsonRequest;
use App\Modules\Text\Json\Operations\YamlToJson\DTO\YamlToJsonResult;

class YamlToJsonService
{
    private YamlToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new YamlToJsonOperation();
    }

    public function convert(
        YamlToJsonRequest $request
    ): YamlToJsonResult
    {
        return $this->operation->execute($request);
    }
}