<?php

namespace App\Modules\Text\Json\Operations\ExcelToJson;

use App\Modules\Text\Json\Helpers\ExcelToJsonHelper;
use App\Modules\Text\Json\Operations\ExcelToJson\DTO\ExcelToJsonRequest;
use App\Modules\Text\Json\Operations\ExcelToJson\DTO\ExcelToJsonResult;
use App\Modules\Text\Json\Operations\ExcelToJson\Validators\ExcelToJsonValidator;

class ExcelToJsonOperation
{

    private ExcelToJsonValidator $validator;

    public function __construct()
    {

        $this->validator=

            new ExcelToJsonValidator();

    }

    public function execute(

        ExcelToJsonRequest $request

    ): ExcelToJsonResult
    {

        $errors=

            $this->validator->validate(

                $request->file

            );

        if(!empty($errors)){

            return new ExcelToJsonResult(

                false,

                "",

                $errors

            );

        }

        $helper=

            new ExcelToJsonHelper();

        return new ExcelToJsonResult(

            true,

            $helper->convert(

                $request->file->getTempName()

            ),

            []

        );

    }

}