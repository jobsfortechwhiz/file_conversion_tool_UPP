<?php

namespace App\Modules\Text\Json\Operations\HclToJson;

use App\Modules\Text\Json\Helpers\HclToJsonHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\HclToJson\DTO\HclToJsonRequest;
use App\Modules\Text\Json\Operations\HclToJson\DTO\HclToJsonResult;
use App\Modules\Text\Json\Operations\HclToJson\Validators\HclToJsonValidator;

class HclToJsonOperation
{

    private HclToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =
            new HclToJsonValidator();
    }

  public function execute(
    HclToJsonRequest $request
): HclToJsonResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new HclToJsonResult(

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


$helper = new HclToJsonHelper();

$template =

    $helper->convert($array);

return new HclToJsonResult(

    true,

    json_encode(

        $template,

        JSON_PRETTY_PRINT

    ),

    []

);
}

}