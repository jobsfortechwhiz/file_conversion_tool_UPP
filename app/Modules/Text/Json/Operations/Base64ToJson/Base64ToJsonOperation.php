<?php

namespace App\Modules\Text\Json\Operations\Base64ToJson;

use App\Modules\Text\Json\Helpers\Base64ToJsonHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\Base64ToJson\DTO\Base64ToJsonRequest;
use App\Modules\Text\Json\Operations\Base64ToJson\DTO\Base64ToJsonResult;
use App\Modules\Text\Json\Operations\Base64ToJson\Validators\Base64ToJsonValidator;

class Base64ToJsonOperation
{

    private Base64ToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =
            new Base64ToJsonValidator();
    }

  public function execute(
    Base64ToJsonRequest $request
): Base64ToJsonResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new Base64ToJsonResult(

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

$helper=new Base64ToJsonHelper();

$array=$helper->convert(
    $request->content
);

return new Base64ToJsonResult(
    true,
    json_encode(
        $array,
        JSON_PRETTY_PRINT
        |
        JSON_UNESCAPED_SLASHES
        |
        JSON_UNESCAPED_UNICODE
    ),
    []
);
}

}