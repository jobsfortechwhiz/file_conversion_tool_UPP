<?php

namespace App\Modules\Text\Json\Operations\PropertiesToJson;

use App\Modules\Text\Json\Helpers\PropertiesToJsonHelper;
use App\Modules\Text\Json\Operations\PropertiesToJson\DTO\PropertiesToJsonRequest;
use App\Modules\Text\Json\Operations\PropertiesToJson\DTO\PropertiesToJsonResult;
use App\Modules\Text\Json\Operations\PropertiesToJson\Validators\PropertiesToJsonValidator;

class PropertiesToJsonOperation
{
    private PropertiesToJsonValidator $validator;

    public function __construct()
    {
        $this->validator = new PropertiesToJsonValidator();
    }

    public function execute(
        PropertiesToJsonRequest $request
    ): PropertiesToJsonResult
    {
        $errors = $this->validator->validate(
            $request->content
        );

        if (!empty($errors)) {

            return new PropertiesToJsonResult(

                false,

                '',

                $errors

            );

        }

        $helper = new PropertiesToJsonHelper();

        $array = $helper->convert(
            $request->content
        );

        return new PropertiesToJsonResult(

            true,

            json_encode(

                $array,

                JSON_PRETTY_PRINT |
                JSON_UNESCAPED_SLASHES |
                JSON_UNESCAPED_UNICODE

            ),

            []

        );
    }
}