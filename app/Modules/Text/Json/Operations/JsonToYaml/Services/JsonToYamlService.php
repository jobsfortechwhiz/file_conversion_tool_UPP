<?php

namespace App\Modules\Text\Json\Operations\JsonToYaml\Services;

use App\Modules\Text\Json\Operations\JsonToYaml\JsonToYamlOperation;
use App\Modules\Text\Json\Operations\JsonToYaml\DTO\JsonToYamlRequest;
use App\Modules\Text\Json\Operations\JsonToYaml\DTO\JsonToYamlResult;

class JsonToYamlService
{
    private JsonToYamlOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToYamlOperation();
    }

    public function convert(
        JsonToYamlRequest $request
    ): JsonToYamlResult
    {
        return $this->operation->execute($request);
    }
}