<?php

namespace App\Modules\Text\Json\Operations\JsonToXml;

use App\Modules\Text\Json\Helpers\JsonToXmlHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToXml\DTO\JsonToXmlRequest;
use App\Modules\Text\Json\Operations\JsonToXml\DTO\JsonToXmlResult;
use App\Modules\Text\Json\Operations\JsonToXml\Validators\JsonToXmlValidator;

class JsonToXmlOperation
{

    private JsonToXmlValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToXmlValidator();
    }

  public function execute(
    JsonToXmlRequest $request
): JsonToXmlResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new JsonToXmlResult(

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

$helper = new JsonToXmlHelper();

$root = "root";

if (
    is_array($array) &&
    count($array) === 1 &&
    !array_is_list($array)
) {
    $root = array_key_first($array);
    $array = reset($array);
}

$xml = $helper->convert($array, $root);

log_message('error', 'STEP 4');

return new JsonToXmlResult(
    true,
    $xml,
    []
);
}

}