<?php

namespace App\Modules\Text\Json\Operations\XmlToJson;

use App\Modules\Text\Json\Helpers\XmlToJsonHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\XmlToJson\DTO\XmlToJsonRequest;
use App\Modules\Text\Json\Operations\XmlToJson\DTO\XmlToJsonResult;
use App\Modules\Text\Json\Operations\XmlToJson\Validators\XmlToJsonValidator;

class XmlToJsonOperation
{

    private XmlToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =
            new XmlToJsonValidator();
    }

  public function execute(
    XmlToJsonRequest $request
): XmlToJsonResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

    if (!empty($errors)) {

        return new XmlToJsonResult(

            false,

            '',

            $errors

        );

    }

//    $array = json_decode(
//     $request->content,
//     true
// );

$helper = new XmlToJsonHelper();

$array = $helper->convert(
    $request->content
);

return new XmlToJsonResult(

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