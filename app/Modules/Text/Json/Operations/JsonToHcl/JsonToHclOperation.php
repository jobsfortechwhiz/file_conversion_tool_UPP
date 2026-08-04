<?php

namespace App\Modules\Text\Json\Operations\JsonToHcl;

use App\Modules\Text\Json\Helpers\JsonToHclHelper;
use App\Modules\Text\Json\Operations\JsonToHcl\DTO\JsonToHclRequest;
use App\Modules\Text\Json\Operations\JsonToHcl\DTO\JsonToHclResult;
use App\Modules\Text\Json\Operations\JsonToHcl\Validators\JsonToHclValidator;

class JsonToHclOperation
{

    private JsonToHclValidator $validator;

    public function __construct()
    {

        $this->validator =

            new JsonToHclValidator();

    }

    public function execute(

        JsonToHclRequest $request

    ): JsonToHclResult
    {

        $errors =

            $this->validator->validate(

                $request->content

            );

        if (!empty($errors)) {

            return new JsonToHclResult(

                false,

                "",

                $errors

            );

        }

        $array = json_decode(

            $request->content,

            true

        );

        $helper =

            new JsonToHclHelper();

        return new JsonToHclResult(

            true,

            $helper->convert($array),

            []

        );

    }

}