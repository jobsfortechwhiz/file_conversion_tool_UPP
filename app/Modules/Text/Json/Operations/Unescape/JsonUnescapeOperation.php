<?php

namespace App\Modules\Text\Json\Operations\Unescape;

use App\Modules\Text\Json\Operations\Unescape\DTO\JsonUnescapeRequest;
use App\Modules\Text\Json\Operations\Unescape\DTO\JsonUnescapeResult;
use App\Modules\Text\Json\Operations\Unescape\Validators\JsonUnescapeValidator;

class JsonUnescapeOperation 
{
    private JsonUnescapeValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonUnescapeValidator();
    }

 public function execute(JsonUnescapeRequest $request): JsonUnescapeResult
{
    $content = trim($request->content);

    /*
     * Already normal JSON
     * (idempotent)
     */

    $normalErrors = $this->validator->validate($content);

    if (empty($normalErrors)) {

        return new JsonUnescapeResult(
            success: true,
            UnescapedContent: $content,
            errors: []
        );

    }

    /*
     * Try unescaping
     */

    $unescaped = stripslashes($content);

    $errors = $this->validator->validate($unescaped);

    if (! empty($errors)) {

        return new JsonUnescapeResult(
            success: false,
            UnescapedContent: '',
            errors: $errors
        );

    }

    return new JsonUnescapeResult(
        success: true,
        UnescapedContent: $unescaped,
        errors: []
    );
}
}