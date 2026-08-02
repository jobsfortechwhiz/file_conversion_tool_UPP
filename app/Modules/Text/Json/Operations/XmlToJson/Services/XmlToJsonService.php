<?php

namespace App\Modules\Text\Json\Operations\XmlToJson\Services;

use App\Modules\Text\Json\Operations\XmlToJson\XmlToJsonOperation;
use App\Modules\Text\Json\Operations\XmlToJson\DTO\XmlToJsonRequest;
use App\Modules\Text\Json\Operations\XmlToJson\DTO\XmlToJsonResult;

class XmlToJsonService
{
    private XmlToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new XmlToJsonOperation();
    }

    public function convert(
        XmlToJsonRequest $request
    ): XmlToJsonResult
    {
        return $this->operation->execute($request);
    }
}