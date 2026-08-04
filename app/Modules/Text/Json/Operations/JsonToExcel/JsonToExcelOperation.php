<?php

namespace App\Modules\Text\Json\Operations\JsonToExcel;

use App\Modules\Text\Json\Helpers\JsonToExcelHelper;
use App\Modules\Text\Json\Operations\JsonToExcel\DTO\JsonToExcelRequest;
use App\Modules\Text\Json\Operations\JsonToExcel\DTO\JsonToExcelResult;
use App\Modules\Text\Json\Operations\JsonToExcel\Validators\JsonToExcelValidator;

class JsonToExcelOperation
{

    private JsonToExcelValidator $validator;

    public function __construct()
    {

        $this->validator =

            new JsonToExcelValidator();

    }

    public function execute(

        JsonToExcelRequest $request

    ): JsonToExcelResult
    {

        $errors =

            $this->validator->validate(

                $request->content

            );

        if (!empty($errors)) {

            return new JsonToExcelResult(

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

            new JsonToExcelHelper();

        return new JsonToExcelResult(

            true,

            $helper->convert(

                $array

            ),

            []

        );

    }

}