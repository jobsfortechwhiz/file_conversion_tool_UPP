<?php

namespace App\Modules\Text\Json\Operations\ExcelToJson;

use App\Modules\Text\Json\Helpers\ExcelToJsonHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\ExcelToJson\DTO\ExcelToJsonRequest;
use App\Modules\Text\Json\Operations\ExcelToJson\DTO\ExcelToJsonResult;
use App\Modules\Text\Json\Operations\ExcelToJson\Validators\ExcelToJsonValidator;

class ExcelToJsonOperation
{

    private ExcelToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =
            new ExcelToJsonValidator();
    }

  public function execute(
    ExcelToJsonRequest $request
): ExcelToJsonResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new ExcelToJsonResult(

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


$helper = new ExcelToJsonHelper();

$template =

    $helper->convert($array);

return new ExcelToJsonResult(

    true,

    json_encode(

        $template,

        JSON_PRETTY_PRINT

    ),

    []

);
}

}