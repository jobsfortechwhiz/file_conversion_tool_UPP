<?php

namespace App\Modules\Text\Json\Operations\KotlinToJson;

use App\Modules\Text\Json\Helpers\KotlinToJsonHelper;
use App\Modules\Text\Json\Operations\KotlinToJson\DTO\KotlinToJsonRequest;
use App\Modules\Text\Json\Operations\KotlinToJson\DTO\KotlinToJsonResult;
use App\Modules\Text\Json\Operations\KotlinToJson\Validators\KotlinToJsonValidator;

class KotlinToJsonOperation
{
    private KotlinToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =
            new KotlinToJsonValidator();
    }

    public function execute(
        KotlinToJsonRequest $request
    ): KotlinToJsonResult {

        $errors =
            $this->validator->validate(
                $request->content
            );

        if (!empty($errors)) {
            return new KotlinToJsonResult(
                false,
                '',
                $errors
            );
        }

        $helper =
            new KotlinToJsonHelper();

        return new KotlinToJsonResult(
            true,
            $helper->convert(
                $request->content
            ),
            []
        );
    }
}