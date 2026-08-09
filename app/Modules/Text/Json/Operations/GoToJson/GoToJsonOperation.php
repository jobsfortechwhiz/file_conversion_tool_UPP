<?php

namespace App\Modules\Text\Json\Operations\GoToJson;

use App\Modules\Text\Json\Helpers\GoToJsonHelper;
use App\Modules\Text\Json\Operations\GoToJson\DTO\GoToJsonRequest;
use App\Modules\Text\Json\Operations\GoToJson\DTO\GoToJsonResult;
use App\Modules\Text\Json\Operations\GoToJson\Validators\GoToJsonValidator;

class GoToJsonOperation
{
    private GoToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =
            new GoToJsonValidator();
    }

    public function execute(
        GoToJsonRequest $request
    ): GoToJsonResult {

        $errors =
            $this->validator->validate(
                $request->content
            );

        if (!empty($errors)) {
            return new GoToJsonResult(
                false,
                '',
                $errors
            );
        }

        $helper =
            new GoToJsonHelper();

        return new GoToJsonResult(
            true,
            $helper->convert(
                $request->content
            ),
            []
        );
    }
}