<?php

namespace App\Modules\Text\Json\Operations\JsonToCsv;

use App\Modules\Text\Json\Helpers\JsonToCsvHelper;

use App\Modules\Text\Json\Operations\JsonToCsv\DTO\JsonToCsvRequest;
use App\Modules\Text\Json\Operations\JsonToCsv\DTO\JsonToCsvResult;
use App\Modules\Text\Json\Operations\JsonToCsv\Validators\JsonToCsvValidator;

class JsonToCsvOperation
{

    private JsonToCsvValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToCsvValidator();
    }

  public function execute(
    JsonToCsvRequest $request
): JsonToCsvResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

    if (!empty($errors)) {

        return new JsonToCsvResult(

            false,

            '',

            $errors

        );

    }

    $decoded = json_decode(

        $request->content,

        true

    );

    $helper =

        new JsonToCsvHelper();

    $csv =

        $helper->convert($decoded);

    return new JsonToCsvResult(

        true,

        $csv,

        []

    );
}

}