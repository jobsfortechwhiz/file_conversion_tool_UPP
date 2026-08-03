<?php

namespace App\Modules\Text\Json\Operations\JsonToGraphQL;

use App\Modules\Text\Json\Helpers\JsonToGraphQLHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToGraphQL\DTO\JsonToGraphQLRequest;
use App\Modules\Text\Json\Operations\JsonToGraphQL\DTO\JsonToGraphQLResult;
use App\Modules\Text\Json\Operations\JsonToGraphQL\Validators\JsonToGraphQLValidator;

class JsonToGraphQLOperation
{

    private JsonToGraphQLValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToGraphQLValidator();
    }

  public function execute(
    JsonToGraphQLRequest $request
): JsonToGraphQLResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new JsonToGraphQLResult(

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


$helper = new JsonToGraphQLHelper();

$schema = $helper->convert($array);

return new JsonToGraphQLResult(

    true,

    json_encode(

        $schema,

        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_SLASHES

    ),

    []

);
}

}