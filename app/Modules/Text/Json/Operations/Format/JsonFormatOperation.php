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
        log_message('debug', '==============================');
    log_message('debug', 'CONTENT RECEIVED:');
    log_message('debug', $request->content);

        $errors = $this->validator->validate($request->content);

         log_message('debug', 'VALIDATOR ERRORS:');
    log_message('debug', json_encode($errors));

        if (! empty($errors)) {
            return new JsonFormatResult(
                success: false,
                formattedContent: '',
                errors: $errors
            );
        }

        $decoded = json_decode($request->content, true);

          log_message('debug', 'JSON LAST ERROR: '.json_last_error_msg());
          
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