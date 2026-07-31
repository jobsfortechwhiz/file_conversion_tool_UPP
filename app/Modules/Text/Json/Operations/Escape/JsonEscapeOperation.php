<?php

namespace App\Modules\Text\Json\Operations\Escape;

use App\Modules\Text\Json\Operations\Escape\DTO\JsonEscapeRequest;
use App\Modules\Text\Json\Operations\Escape\DTO\JsonEscapeResult;
use App\Modules\Text\Json\Operations\Escape\Validators\JsonEscapeValidator;

class JsonEscapeOperation 
{
    private JsonEscapeValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonEscapeValidator();
    }

  public function execute(JsonEscapeRequest $request): JsonEscapeResult
{
    $content = trim($request->content);

    // Already escaped (idempotent)
    if (str_contains($content, '\\"')) {

        return new JsonEscapeResult(
            success: true,
            escapedContent: $content,
            errors: []
        );

    }

    // Must be valid JSON before escaping
    $errors = $this->validator->validate($content);

    if (! empty($errors)) {

        return new JsonEscapeResult(
            success: false,
            escapedContent: '',
            errors: $errors
        );

    }

    $escaped = addslashes($content);

    return new JsonEscapeResult(
        success: true,
        escapedContent: $escaped,
        errors: []
    );
}
}