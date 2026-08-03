<?php

namespace App\Modules\Text\Json\Operations\JsonToExcel;

use App\Modules\Text\Json\Helpers\JsonToExcelHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToExcel\DTO\JsonToExcelRequest;
use App\Modules\Text\Json\Operations\JsonToExcel\DTO\JsonToExcelResult;
use App\Modules\Text\Json\Operations\JsonToExcel\Validators\JsonToExcelValidator;

class JsonToExcelOperation
{

    private JsonToExcelValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToExcelValidator();
    }

  public function execute(
    JsonToExcelRequest $request
): JsonToExcelResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new JsonToExcelResult(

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


$helper = new JsonToExcelHelper();

$schema = $helper->convert($array);

return new JsonToExcelResult(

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