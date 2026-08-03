<?php

namespace App\Modules\Text\Json\Operations\GraphQLToJson;

use App\Modules\Text\Json\Helpers\GraphQLToJsonHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\GraphQLToJson\DTO\GraphQLToJsonRequest;
use App\Modules\Text\Json\Operations\GraphQLToJson\DTO\GraphQLToJsonResult;
use App\Modules\Text\Json\Operations\GraphQLToJson\Validators\GraphQLToJsonValidator;

class GraphQLToJsonOperation
{

    private GraphQLToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =
            new GraphQLToJsonValidator();
    }

  public function execute(
    GraphQLToJsonRequest $request
): GraphQLToJsonResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new GraphQLToJsonResult(

            false,

            '',

            $errors

        );

    }

   $array = json_decode(
    $request->content,
    true
);
log_message('error', 'STEP 2');

if (
    is_array($array) &&
    count($array) === 1 &&
    !array_is_list($array)
) {
    $root = array_key_first($array);
    $array = reset($array);
}


$helper = new GraphQLToJsonHelper();

$template =

    $helper->convert($array);

return new GraphQLToJsonResult(

    true,

    json_encode(

        $template,

        JSON_PRETTY_PRINT

    ),

    []

);
}

}