<?php

namespace App\Modules\Text\Json\Operations\JsonToHtml;

use App\Modules\Text\Json\Helpers\JsonToHtmlHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToHtml\DTO\JsonToHtmlRequest;
use App\Modules\Text\Json\Operations\JsonToHtml\DTO\JsonToHtmlResult;
use App\Modules\Text\Json\Operations\JsonToHtml\Validators\JsonToHtmlValidator;
use ZipArchive;

use App\Modules\Text\Json\Common\Tabular\ReadableHtmlBuilder;

use App\Modules\Text\Json\Common\Tabular\FlattenedHtmlBuilder;

class JsonToHtmlOperation
{

    private JsonToHtmlValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToHtmlValidator();
    }

  public function execute(
    JsonToHtmlRequest $request
): JsonToHtmlResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

    if (!empty($errors)) {

        return new JsonToHtmlResult(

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

    return new JsonToHtmlResult(

        false,

        "",

        [

            "JSON root must be an object or array."

        ]

    );

}

$zipPath =
    WRITEPATH .
    "exports/output_html.zip";

$helper =
    new JsonToHtmlHelper();

$helper->convert(
    $decoded,
    $zipPath
);

return new JsonToHtmlResult(
    true,
    $zipPath,
    []
);
}

}