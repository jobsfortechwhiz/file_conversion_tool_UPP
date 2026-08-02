<?php

namespace App\Modules\Text\Json\Operations\JsonToAvro;

use App\Modules\Text\Json\Helpers\JsonToAvroHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToAvro\DTO\JsonToAvroRequest;
use App\Modules\Text\Json\Operations\JsonToAvro\DTO\JsonToAvroResult;
use App\Modules\Text\Json\Operations\JsonToAvro\Validators\JsonToAvroValidator;

class JsonToAvroOperation
{

    private JsonToAvroValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToAvroValidator();
    }

  public function execute(
    JsonToAvroRequest $request
): JsonToAvroResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new JsonToAvroResult(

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


$helper = new JsonToAvroHelper();

$schema = $helper->convert($array);

return new JsonToAvroResult(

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