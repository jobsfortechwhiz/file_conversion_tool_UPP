<?php

namespace App\Modules\Text\Json\Operations\MarkdownToJson;

use App\Modules\Text\Json\Common\Tabular\MarkdownParser;

use App\Modules\Text\Json\Common\JsonRebuilder;

use App\Modules\Text\Json\Operations\MarkdownToJson\DTO\MarkdownToJsonRequest;

use App\Modules\Text\Json\Operations\MarkdownToJson\DTO\MarkdownToJsonResult;

use App\Modules\Text\Json\Operations\MarkdownToJson\Validators\MarkdownToJsonValidator;

class MarkdownToJsonOperation
{

    private MarkdownToJsonValidator $validator;

    public function __construct()
    {

        $this->validator =

            new MarkdownToJsonValidator();

    }

    public function execute(
        MarkdownToJsonRequest $request
    ): MarkdownToJsonResult
    {

        $errors =

            $this->validator->validate(

                $request->content

            );

        if(!empty($errors)){

            return new MarkdownToJsonResult(

                false,

                "",

                $errors

            );

        }

        $parser =

            new MarkdownParser();

        $rows =

            $parser->parseContent(

                $request->content

            );

       return new MarkdownToJsonResult(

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