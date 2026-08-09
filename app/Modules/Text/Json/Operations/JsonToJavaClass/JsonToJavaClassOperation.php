<?php

namespace App\Modules\Text\Json\Operations\JsonToJavaClass;

use App\Modules\Text\Json\Helpers\JsonToJavaClassHelper;
use App\Modules\Text\Json\Operations\JsonToJavaClass\DTO\JsonToJavaClassRequest;
use App\Modules\Text\Json\Operations\JsonToJavaClass\Validators\JsonToJavaClassValidator;

class JsonToJavaClassOperation
{
    private JsonToJavaClassValidator $validator;

    private JsonToJavaClassHelper $helper;

    public function __construct(
        JsonToJavaClassValidator $validator,
        JsonToJavaClassHelper $helper
    ) {
        $this->validator = $validator;
        $this->helper = $helper;
    }

    public function execute(
        JsonToJavaClassRequest $request
    ): string {

        $content = trim($request->content);

        if ($content === '') {
            throw new \InvalidArgumentException(
                'JSON content cannot be empty.'
            );
        }

        // Validate JSON
        $decoded = json_decode(
            $content,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        log_message(
            'error',
            'JsonToJavaClass CONTENT RECEIVED: ' . $content
        );

        log_message(
            'error',
            'Decoded type: ' . gettype($decoded)
        );

        // IMPORTANT: send the JSON STRING to the helper
        $result = $this->helper->convert($content);

        log_message(
            'error',
            'JSON TO JAVA GENERATED: ' . $result
        );

        return $result;
    }
}