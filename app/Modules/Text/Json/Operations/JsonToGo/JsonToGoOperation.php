<?php

namespace App\Modules\Text\Json\Operations\JsonToGo;

use App\Modules\Text\Json\Helpers\JsonToGoHelper;
use App\Modules\Text\Json\Operations\JsonToGo\DTO\JsonToGoRequest;
use App\Modules\Text\Json\Operations\JsonToGo\DTO\JsonToGoResult;
use App\Modules\Text\Json\Operations\JsonToGo\Validators\JsonToGoValidator;

class JsonToGoOperation
{
    private JsonToGoValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToGoValidator();
    }

    public function execute(
        JsonToGoRequest $request
    ): JsonToGoResult {

        $errors =
            $this->validator->validate(
                $request->content
            );

        if (!empty($errors)) {
            return new JsonToGoResult(
                false,
                '',
                $errors
            );
        }

        $data =
            json_decode(
                $request->content,
                true
            );

        $helper =
            new JsonToGoHelper();

        return new JsonToGoResult(
            true,
            $helper->convert($request->content),
            []
        );
    }
}