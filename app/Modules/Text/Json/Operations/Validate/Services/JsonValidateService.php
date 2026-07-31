<?php

namespace App\Modules\Text\Json\Operations\Validate\Services;

use App\Modules\Text\Json\Operations\Validate\DTO\JsonValidateRequest;
use App\Modules\Text\Json\Operations\Validate\DTO\JsonValidateResult;
use App\Modules\Text\Json\Operations\Validate\JsonValidateOperation;

class JsonValidateService
{
    private JsonValidateOperation $operation;

    public function __construct()
    {
       $this->operation = new JsonValidateOperation();
    }

 public function validate(
    JsonValidateRequest $request
): JsonValidateResult
{
    return $this->operation->execute($request);
}
}