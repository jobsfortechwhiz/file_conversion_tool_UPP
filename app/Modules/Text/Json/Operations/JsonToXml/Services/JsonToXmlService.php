<?php

namespace App\Modules\Text\Json\Operations\JsonToXml\Services;

use App\Modules\Text\Json\Operations\JsonToXml\JsonToXmlOperation;
use App\Modules\Text\Json\Operations\JsonToXml\DTO\JsonToXmlRequest;
use App\Modules\Text\Json\Operations\JsonToXml\DTO\JsonToXmlResult;

class JsonToXmlService
{
    private JsonToXmlOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToXmlOperation();
    }

    public function convert(
        JsonToXmlRequest $request
    ): JsonToXmlResult
    {
        return $this->operation->execute($request);
    }
}