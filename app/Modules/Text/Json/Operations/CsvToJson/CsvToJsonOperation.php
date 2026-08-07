<?php

namespace App\Modules\Text\Json\Operations\CsvToJson;

use App\Modules\Text\Json\Common\Tabular\CsvParser;

use App\Modules\Text\Json\Common\JsonRebuilder;

use App\Modules\Text\Json\Operations\CsvToJson\DTO\CsvToJsonRequest;

use App\Modules\Text\Json\Operations\CsvToJson\DTO\CsvToJsonResult;

use App\Modules\Text\Json\Operations\CsvToJson\Validators\CsvToJsonValidator;

class CsvToJsonOperation
{

    private CsvToJsonValidator $validator;

    public function __construct()
    {

        $this->validator =

            new CsvToJsonValidator();

    }

    public function execute(
        CsvToJsonRequest $request
    ): CsvToJsonResult
    {

        $errors =

            $this->validator->validate(

                $request->content

            );

        if(!empty($errors)){

            return new CsvToJsonResult(

                false,

                "",

                $errors

            );

        }

        $parser =

            new CsvParser();

        $rows =

            $parser->parseContent(

                $request->content

            );

       return new CsvToJsonResult(

    true,

    json_encode(

        $rows,

        JSON_PRETTY_PRINT
        |
        JSON_UNESCAPED_UNICODE

    ),

    []

);

    }

}