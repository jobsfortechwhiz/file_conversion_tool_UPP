<?php

namespace App\Modules\Text\Json\Operations\HtmlToJson;

use App\Modules\Text\Json\Common\Tabular\HtmlParser;

use App\Modules\Text\Json\Common\JsonRebuilder;

use App\Modules\Text\Json\Operations\HtmlToJson\DTO\HtmlToJsonRequest;

use App\Modules\Text\Json\Operations\HtmlToJson\DTO\HtmlToJsonResult;

use App\Modules\Text\Json\Operations\HtmlToJson\Validators\HtmlToJsonValidator;

class HtmlToJsonOperation
{

    private HtmlToJsonValidator $validator;

    public function __construct()
    {

        $this->validator =

            new HtmlToJsonValidator();

    }

    public function execute(
        HtmlToJsonRequest $request
    ): HtmlToJsonResult
    {

        $errors =

            $this->validator->validate(

                $request->content

            );

        if(!empty($errors)){

            return new HtmlToJsonResult(

                false,

                "",

                $errors

            );

        }

        $parser =

            new HtmlParser();

        $rows =

            $parser->parseContent(

                $request->content

            );

       return new HtmlToJsonResult(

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