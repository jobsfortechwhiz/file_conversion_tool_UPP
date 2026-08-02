<?php

namespace App\Modules\Text\Json\Operations\JavaClassToJson;

use App\Modules\Text\Json\Helpers\JavaClassToJsonHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JavaClassToJson\DTO\JavaClassToJsonRequest;
use App\Modules\Text\Json\Operations\JavaClassToJson\DTO\JavaClassToJsonResult;
use App\Modules\Text\Json\Operations\JavaClassToJson\Validators\JavaClassToJsonValidator;

class JavaClassToJsonOperation
{

    private JavaClassToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JavaClassToJsonValidator();
    }

  public function execute(
    JavaClassToJsonRequest $request
): JavaClassToJsonResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new JavaClassToJsonResult(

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

$helper = new JavaClassToJsonHelper();

$array = $helper->convert(
    $request->content
);

return new JavaClassToJsonResult(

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