<?php

namespace App\Modules\Text\Json\Operations\YamlToJson;

use App\Modules\Text\Json\Helpers\YamlToJsonHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\YamlToJson\DTO\YamlToJsonRequest;
use App\Modules\Text\Json\Operations\YamlToJson\DTO\YamlToJsonResult;
use App\Modules\Text\Json\Operations\YamlToJson\Validators\YamlToJsonValidator;

class YamlToJsonOperation
{

    private YamlToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =
            new YamlToJsonValidator();
    }

  public function execute(
    YamlToJsonRequest $request
): YamlToJsonResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new YamlToJsonResult(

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

$helper = new YamlToJsonHelper();

$root = "root";

if (
    is_array($array) &&
    count($array) === 1 &&
    !array_is_list($array)
) {
    $root = array_key_first($array);
    $array = reset($array);
}

$array = $helper->convert(
    $request->content
);

return new YamlToJsonResult(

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