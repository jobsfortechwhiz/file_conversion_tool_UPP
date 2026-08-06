<?php

namespace App\Modules\Text\Json\Operations\JsonToTsv;

use App\Modules\Text\Json\Helpers\JsonToTsvHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToTsv\DTO\JsonToTsvRequest;
use App\Modules\Text\Json\Operations\JsonToTsv\DTO\JsonToTsvResult;
use App\Modules\Text\Json\Operations\JsonToTsv\Validators\JsonToTsvValidator;
use ZipArchive;

use App\Modules\Text\Json\Common\Tabular\ReadableTsvBuilder;

use App\Modules\Text\Json\Common\Tabular\FlattenedTsvBuilder;

class JsonToTsvOperation
{

    private JsonToTsvValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToTsvValidator();
    }

  public function execute(
    JsonToTsvRequest $request
): JsonToTsvResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

    if (!empty($errors)) {

        return new JsonToTsvResult(

            false,

            '',

            $errors

        );

    }

   $decoded = json_decode(

    $request->content,

    true

);

if (!is_array($decoded)) {

    return new JsonToTsvResult(

        false,

        "",

        [

            "JSON root must be an object or array."

        ]

    );

}

$zipPath =
    WRITEPATH .
    "exports/output_tsv.zip";

$helper =
    new JsonToTsvHelper();

$helper->convert(
    $decoded,
    $zipPath
);

return new JsonToTsvResult(
    true,
    $zipPath,
    []
);
}

}