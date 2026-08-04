<?php

namespace App\Modules\Text\Json\Operations\JsonToGraphql;

use App\Modules\Text\Json\Helpers\JsonToGraphqlHelper;
use App\Modules\Text\Json\Operations\JsonToGraphql\DTO\JsonToGraphqlRequest;
use App\Modules\Text\Json\Operations\JsonToGraphql\DTO\JsonToGraphqlResult;
use App\Modules\Text\Json\Operations\JsonToGraphql\Validators\JsonToGraphqlValidator;

class JsonToGraphqlOperation
{

    private JsonToGraphqlValidator $validator;

    public function __construct()
    {

        $this->validator =

            new JsonToGraphqlValidator();

    }

    public function execute(

        JsonToGraphqlRequest $request

    ): JsonToGraphqlResult
    {

        $errors =

            $this->validator->validate(

                $request->content

            );

        if(!empty($errors)){

            return new JsonToGraphqlResult(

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

            new JsonToGraphqlHelper();

        return new JsonToGraphqlResult(

            true,

            $helper->convert($array),

            []

        );

    }

}