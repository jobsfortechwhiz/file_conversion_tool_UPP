<?php

namespace App\Modules\Text\Json\Operations\JsonToYaml;

use App\Modules\Text\Json\Helpers\JsonToYamlHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToYaml\DTO\JsonToYamlRequest;
use App\Modules\Text\Json\Operations\JsonToYaml\DTO\JsonToYamlResult;
use App\Modules\Text\Json\Operations\JsonToYaml\Validators\JsonToYamlValidator;

class JsonToYamlOperation
{

    private JsonToYamlValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToYamlValidator();
    }

  public function execute(
    JsonToYamlRequest $request
): JsonToYamlResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new JsonToYamlResult(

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

$helper = new JsonToYamlHelper();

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

return new JsonToYamlResult(
    true,
    $xml,
    []
);
}

}