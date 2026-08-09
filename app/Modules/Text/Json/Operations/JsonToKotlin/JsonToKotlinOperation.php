<?php

namespace App\Modules\Text\Json\Operations\JsonToKotlin;

use App\Modules\Text\Json\Helpers\JsonToKotlinHelper;
use App\Modules\Text\Json\Operations\JsonToKotlin\DTO\JsonToKotlinRequest;
use App\Modules\Text\Json\Operations\JsonToKotlin\DTO\JsonToKotlinResult;
use App\Modules\Text\Json\Operations\JsonToKotlin\Validators\JsonToKotlinValidator;

class JsonToKotlinOperation
{
    private JsonToKotlinValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToKotlinValidator();
    }

    public function execute(
        JsonToKotlinRequest $request
    ): JsonToKotlinResult {

        $errors =
            $this->validator->validate(
                $request->content
            );

        if (!empty($errors)) {
            return new JsonToKotlinResult(
                false,
                '',
                $errors
            );
        }

       $json = trim($request->content);

        $helper =
            new JsonToKotlinHelper();

        return new JsonToKotlinResult(
            true,
            $helper->convert($json),
            []
        );
    }
}