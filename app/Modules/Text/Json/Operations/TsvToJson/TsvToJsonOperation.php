<?php

namespace App\Modules\Text\Json\Operations\TsvToJson;

use App\Modules\Text\Json\Common\Tabular\TsvParser;

use App\Modules\Text\Json\Common\JsonRebuilder;

use App\Modules\Text\Json\Operations\TsvToJson\DTO\TsvToJsonRequest;

use App\Modules\Text\Json\Operations\TsvToJson\DTO\TsvToJsonResult;

use App\Modules\Text\Json\Operations\TsvToJson\Validators\TsvToJsonValidator;

class TsvToJsonOperation
{

    private TsvToJsonValidator $validator;

    public function __construct()
    {

        $this->validator =

            new TsvToJsonValidator();

    }

    public function execute(
        TsvToJsonRequest $request
    ): TsvToJsonResult
    {

        $errors =

            $this->validator->validate(

                $request->content

            );

        if(!empty($errors)){

            return new TsvToJsonResult(

                false,

                "",

                $errors

            );

        }

        $parser =

            new TsvParser();

        $rows =

            $parser->parseContent(

                $request->content

            );

       return new TsvToJsonResult(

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