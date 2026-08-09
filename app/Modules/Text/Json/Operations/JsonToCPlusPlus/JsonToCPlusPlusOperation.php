<?php

namespace App\Modules\Text\Json\Operations\JsonToCPlusPlus;

use App\Modules\Text\Json\Helpers\JsonToCPlusPlusHelper;
use App\Modules\Text\Json\Operations\JsonToCPlusPlus\DTO\JsonToCPlusPlusRequest;
use App\Modules\Text\Json\Operations\JsonToCPlusPlus\DTO\JsonToCPlusPlusResult;
use App\Modules\Text\Json\Operations\JsonToCPlusPlus\Validators\JsonToCPlusPlusValidator;

class JsonToCPlusPlusOperation
{
    private JsonToCPlusPlusValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToCPlusPlusValidator();
    }

    public function execute(
        JsonToCPlusPlusRequest $request
    ): JsonToCPlusPlusResult {

        $errors =
            $this->validator->validate(
                $request->content
            );

        if (!empty($errors)) {
            return new JsonToCPlusPlusResult(
                false,
                '',
                $errors
            );
        }

        $data = json_decode(
            $request->content,
            true
        );

        $helper =
            new JsonToCPlusPlusHelper();

        $cpp =
            $helper->convert($request->content);

        return new JsonToCPlusPlusResult(
            true,
            $cpp,
            []
        );
    }
}