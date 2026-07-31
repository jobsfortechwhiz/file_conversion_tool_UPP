<?php

namespace App\Modules\Text\Json\Operations\Minify;

use App\Modules\Text\Json\Operations\Minify\DTO\JsonMinifyRequest;
use App\Modules\Text\Json\Operations\Minify\DTO\JsonMinifyResult;
use App\Modules\Text\Json\Operations\Minify\Validators\JsonMinifyValidator;

class JsonMinifyOperation 
{
  private JsonMinifyValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonMinifyValidator();
    }

 public function execute(
    JsonMinifyRequest $request
): JsonMinifyResult {

    $errors = $this->validator->validate($request->content);

    if (!empty($errors)) {

        return new JsonMinifyResult(
            success: false,
            minifiedContent: '',
            errors: $errors
        );

    }

    $decoded = json_decode($request->content, true);

    $minified = json_encode($decoded);

    return new JsonMinifyResult(
        success: true,
        minifiedContent: $minified,
        errors: []
    );

}
}