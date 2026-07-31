<?php

namespace App\Modules\Text\Json\Operations\Validate;

use App\Modules\Text\Json\Operations\Validate\DTO\JsonValidateRequest;
use App\Modules\Text\Json\Operations\Validate\DTO\JsonValidateResult;
use App\Modules\Text\Json\Operations\Validate\Validators\JsonValidateValidator;

class JsonValidateOperation 
{
  private JsonValidateValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonValidateValidator();
    }

public function execute(
    JsonValidateRequest $request
): JsonValidateResult
{
    $errors = $this->validator->validate($request->content);

    if (!empty($errors)) {
        return new JsonValidateResult(
            false,
            false,
            $errors
        );
    }

    return new JsonValidateResult(
        true,
        true,
        []
    );
}
}