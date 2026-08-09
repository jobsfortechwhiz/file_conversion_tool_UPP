<?php

namespace App\Modules\Text\Json\Operations\JsonToPhp;

use App\Modules\Text\Json\Helpers\JsonToPhpHelper;
use App\Modules\Text\Json\Operations\JsonToPhp\DTO\JsonToPhpRequest;
use App\Modules\Text\Json\Operations\JsonToPhp\DTO\JsonToPhpResult;
use App\Modules\Text\Json\Operations\JsonToPhp\Validators\JsonToPhpValidator;

class JsonToPhpOperation
{
    private JsonToPhpValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonToPhpValidator();
    }

    public function execute(
        JsonToPhpRequest $request
    ): JsonToPhpResult {

        $errors = $this->validator->validate(
            $request->content
        );

        if (!empty($errors)) {
            return new JsonToPhpResult(
                false,
                '',
                $errors
            );
        }

        $data = json_decode(
            $request->content,
            true
        );

        $helper = new JsonToPhpHelper();

        $php = $helper->convert($request->content);

        log_message(
            'error',
            'JSON TO PHP GENERATED: ' . $php
        );

        return new JsonToPhpResult(
            true,
            $php,
            []
        );
    }
}