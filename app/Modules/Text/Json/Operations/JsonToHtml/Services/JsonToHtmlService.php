<?php

namespace App\Modules\Text\Json\Operations\JsonToHtml\Services;

use App\Modules\Text\Json\Operations\JsonToHtml\JsonToHtmlOperation;
use App\Modules\Text\Json\Operations\JsonToHtml\DTO\JsonToHtmlRequest;
use App\Modules\Text\Json\Operations\JsonToHtml\DTO\JsonToHtmlResult;

class JsonToHtmlService
{
    private JsonToHtmlOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToHtmlOperation();
    }

    public function convert(
        JsonToHtmlRequest $request
    ): JsonToHtmlResult
    {
        return $this->operation->execute($request);
    }
}