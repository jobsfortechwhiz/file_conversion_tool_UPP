<?php

namespace App\Modules\Text\Json\Operations\PhpToJson;

use App\Modules\Text\Json\Helpers\PhpToJsonHelper;
use App\Modules\Text\Json\Operations\PhpToJson\DTO\PhpToJsonRequest;
use App\Modules\Text\Json\Operations\PhpToJson\DTO\PhpToJsonResult;
use App\Modules\Text\Json\Operations\PhpToJson\Validators\PhpToJsonValidator;

class PhpToJsonOperation
{
    private PhpToJsonValidator $validator;

    public function __construct()
    {
        $this->validator = new PhpToJsonValidator();
    }

    public function execute(
        PhpToJsonRequest $request
    ): PhpToJsonResult {

        $errors = $this->validator->validate($request->content);

        if (!empty($errors)) {
            return new PhpToJsonResult(
                false,
                '',
                $errors
            );
        }

        $helper = new PhpToJsonHelper();

        return new PhpToJsonResult(
            true,
            $helper->convert($request->content),
            []
        );
    }
}