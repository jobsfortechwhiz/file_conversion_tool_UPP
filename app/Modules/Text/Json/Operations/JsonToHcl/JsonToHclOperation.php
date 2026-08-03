<?php

namespace App\Modules\Text\Json\Operations\JsonToHcl;

use App\Modules\Text\Json\Helpers\JsonToHclHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToHcl\DTO\JsonToHclRequest;
use App\Modules\Text\Json\Operations\JsonToHcl\DTO\JsonToHclResult;
use App\Modules\Text\Json\Operations\JsonToHcl\Validators\JsonToHclValidator;

class JsonToHclOperation
{

    private JsonToHclValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToHclValidator();
    }

  public function execute(
    JsonToHclRequest $request
): JsonToHclResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new JsonToHclResult(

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


$helper = new JsonToHclHelper();

$schema = $helper->convert($array);

return new JsonToHclResult(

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