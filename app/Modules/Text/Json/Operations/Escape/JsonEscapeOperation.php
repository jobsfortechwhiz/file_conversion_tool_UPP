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
        $errors = $this->validator->validate($request->content);

        if (! empty($errors)) {
            return new JsonEscapeResult(
                success: false,
                escapedContent: '',
                errors: $errors
            );
        }
/*
        $decoded = json_decode($request->content, true);

        $Escapeted = json_encode(
            $decoded,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );
*/
        $escaped = addslashes($request->content);
      

return new JsonEscapeResult(
    true,
    $escaped,
    []
);
    }
}