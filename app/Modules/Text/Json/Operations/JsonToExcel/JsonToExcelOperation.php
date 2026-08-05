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

    $json = json_decode(

        $request->content,

        true

    );

    if (

        !is_array($json)

    ) {

        return new JsonToExcelResult(

            false,

            "",

            [

                "Invalid JSON."

            ]

        );

    }

    /*
    ZIP file path
    */

    $zipPath =

        WRITEPATH .

        "exports/output_excel.zip";

    $helper =

        new JsonToExcelHelper();

    $helper->convert(

        $json,

        $zipPath

    );

    return new JsonToExcelResult(

        true,

        $zipPath,

        []

    );

}

}