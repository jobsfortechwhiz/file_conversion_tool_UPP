<?php

namespace App\Modules\Text\Json\Operations\JsonToJavaClass;

use App\Modules\Text\Json\Helpers\JsonToJavaClassHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToJavaClass\DTO\JsonToJavaClassRequest;
use App\Modules\Text\Json\Operations\JsonToJavaClass\DTO\JsonToJavaClassResult;
use App\Modules\Text\Json\Operations\JsonToJavaClass\Validators\JsonToJavaClassValidator;

class JsonToJavaClassOperation
{

    private JsonToJavaClassValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToJavaClassValidator();
    }

  public function execute(
    JsonToJavaClassRequest $request
): JsonToJavaClassResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new JsonToJavaClassResult(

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

log_message('error', 'Decoded type: '.gettype($array));
log_message('error', print_r($array, true));

$helper = new JsonToJavaClassHelper();

$java = $helper->convert($array);

return new JsonToJavaClassResult(

    true,

    $java,

    []

);
}

}