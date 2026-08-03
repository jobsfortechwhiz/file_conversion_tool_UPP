<?php

namespace App\Modules\Text\Json\Operations\JsonToSql;

use App\Modules\Text\Json\Helpers\JsonToSqlHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToSql\DTO\JsonToSqlRequest;
use App\Modules\Text\Json\Operations\JsonToSql\DTO\JsonToSqlResult;
use App\Modules\Text\Json\Operations\JsonToSql\Validators\JsonToSqlValidator;

class JsonToSqlOperation
{

    private JsonToSqlValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToSqlValidator();
    }

  public function execute(
    JsonToSqlRequest $request
): JsonToSqlResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

        log_message('error', 'STEP 1');
    if (!empty($errors)) {

        return new JsonToSqlResult(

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


$helper = new JsonToSqlHelper();

$sql = $helper->convert($array);

return new JsonToSqlResult(

    true,

    $sql,

    []

);
}

}