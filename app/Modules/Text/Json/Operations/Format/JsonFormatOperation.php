<?php

namespace App\Modules\Text\Json\Operations\Format;

use App\Modules\Text\Json\Operations\Format\DTO\JsonFormatRequest;
use App\Modules\Text\Json\Operations\Format\DTO\JsonFormatResult;
use App\Modules\Text\Json\Operations\Format\Validators\JsonFormatValidator;

class JsonFormatOperation 
{
    private JsonFormatValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonFormatValidator();
    }

    public function execute(JsonFormatRequest $request): JsonFormatResult
    {
        $errors = $this->validator->validate($request->content);

        if (! empty($errors)) {
            return new JsonFormatResult(
                success: false,
                formattedContent: '',
                errors: $errors
            );
        }

        $decoded = json_decode($request->content, true);

        $formatted = json_encode(
            $decoded,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
        );

        return new JsonFormatResult(
            success: true,
            formattedContent: $formatted,
            errors: []
        );
    }
}