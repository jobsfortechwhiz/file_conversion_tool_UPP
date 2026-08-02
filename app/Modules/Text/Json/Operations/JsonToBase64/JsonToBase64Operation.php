<?php

namespace App\Modules\Text\Json\Operations\JsonToBase64;

use App\Modules\Text\Json\Helpers\JsonToBase64Helper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToBase64\DTO\JsonToBase64Request;
use App\Modules\Text\Json\Operations\JsonToBase64\DTO\JsonToBase64Result;
use App\Modules\Text\Json\Operations\JsonToBase64\Validators\JsonToBase64Validator;

class JsonToBase64Operation
{

    private JsonToBase64Validator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToBase64Validator();
    }

  public function execute(
    JsonToBase64Request $request
): JsonToBase64Result
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new JsonToBase64Result(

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


$helper=new JsonToBase64Helper();

$Base64=$helper->convert($array);

return new JsonToBase64Result(
    true,
    $Base64,
    []
);
}

}