<?php

namespace App\Modules\Text\Json\Operations\GraphqlToJson;

use App\Modules\Text\Json\Helpers\GraphqlToJsonHelper;
use App\Modules\Text\Json\Operations\GraphqlToJson\DTO\GraphqlToJsonRequest;
use App\Modules\Text\Json\Operations\GraphqlToJson\DTO\GraphqlToJsonResult;
use App\Modules\Text\Json\Operations\GraphqlToJson\Validators\GraphqlToJsonValidator;

class GraphqlToJsonOperation
{

    private GraphqlToJsonValidator $validator;

    public function __construct()
    {

        $this->validator=

            new GraphqlToJsonValidator();

    }

    public function execute(

        GraphqlToJsonRequest $request

    ): GraphqlToJsonResult
    {

        $errors=$this->validator->validate(

            $request->content

        );

        if(!empty($errors)){

            return new GraphqlToJsonResult(

                false,

                "",

                $errors

            );

        }

        $helper=new GraphqlToJsonHelper();

        $array=$helper->convert(

            $request->content

        );

        return new GraphqlToJsonResult(

            true,

            json_encode(

                $array,

                JSON_PRETTY_PRINT|

                JSON_UNESCAPED_SLASHES|

                JSON_UNESCAPED_UNICODE

            ),

            []

        );

    }

}