<?php

namespace App\Modules\Text\Json\Operations\SqlToJson;

use App\Modules\Text\Json\Helpers\SqlToJsonHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\SqlToJson\DTO\SqlToJsonRequest;
use App\Modules\Text\Json\Operations\SqlToJson\DTO\SqlToJsonResult;
use App\Modules\Text\Json\Operations\SqlToJson\Validators\SqlToJsonValidator;

class SqlToJsonOperation
{

    private SqlToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =
            new SqlToJsonValidator();
    }

  public function execute(
    SqlToJsonRequest $request
): SqlToJsonResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new SqlToJsonResult(

            false,

            '',

            $errors

        );

    }

  
log_message('error', 'STEP 2');



$helper = new SqlToJsonHelper();

$array = $helper->convert(

    $request->content

);

return new SqlToJsonResult(

    true,

    json_encode(

        $array,

        JSON_PRETTY_PRINT |
        JSON_UNESCAPED_SLASHES |
        JSON_UNESCAPED_UNICODE

    ),

    []

);
}

}