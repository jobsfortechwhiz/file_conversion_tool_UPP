<?php

namespace App\Modules\Text\Json\Operations\AvroToJson;

use App\Modules\Text\Json\Helpers\AvroToJsonHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\AvroToJson\DTO\AvroToJsonRequest;
use App\Modules\Text\Json\Operations\AvroToJson\DTO\AvroToJsonResult;
use App\Modules\Text\Json\Operations\AvroToJson\Validators\AvroToJsonValidator;

class AvroToJsonOperation
{

    private AvroToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =
            new AvroToJsonValidator();
    }

  public function execute(
    AvroToJsonRequest $request
): AvroToJsonResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new AvroToJsonResult(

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


$helper = new AvroToJsonHelper();

$template =

    $helper->convert($array);

return new AvroToJsonResult(

    true,

    json_encode(

        $template,

        JSON_PRETTY_PRINT

    ),

    []

);
}

}