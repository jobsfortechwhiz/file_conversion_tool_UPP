<?php

namespace App\Modules\Text\Json\Operations\JsonToProperties;

use App\Modules\Text\Json\Helpers\JsonToPropertiesHelper;
use App\Modules\Text\Json\Operations\JsonToProperties\DTO\JsonToPropertiesRequest;
use App\Modules\Text\Json\Operations\JsonToProperties\DTO\JsonToPropertiesResult;
use App\Modules\Text\Json\Operations\JsonToProperties\Validators\JsonToPropertiesValidator;

class JsonToPropertiesOperation
{
    private JsonToPropertiesValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonToPropertiesValidator();
    }

    public function execute(
        JsonToPropertiesRequest $request
    ): JsonToPropertiesResult
    {
        $errors = $this->validator->validate(
            $request->content
        );

        if (!empty($errors)) {

            return new JsonToPropertiesResult(

                false,

                '',

                $errors

            );

        }

        $array = json_decode(

            $request->content,

            true

        );

        $helper = new JsonToPropertiesHelper();

        $properties = $helper->convert($array);

        return new JsonToPropertiesResult(

            true,

            $properties,

            []

        );
    }
}