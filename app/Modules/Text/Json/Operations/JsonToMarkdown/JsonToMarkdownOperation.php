<?php

namespace App\Modules\Text\Json\Operations\JsonToMarkdown;

use App\Modules\Text\Json\Helpers\JsonToMarkdownHelper;
use App\Modules\Text\Json\Helpers\JsonValidatorHelper;

use App\Modules\Text\Json\Operations\JsonToMarkdown\DTO\JsonToMarkdownRequest;
use App\Modules\Text\Json\Operations\JsonToMarkdown\DTO\JsonToMarkdownResult;
use App\Modules\Text\Json\Operations\JsonToMarkdown\Validators\JsonToMarkdownValidator;
use ZipArchive;

use App\Modules\Text\Json\Common\Tabular\ReadableMarkdownBuilder;

use App\Modules\Text\Json\Common\Tabular\FlattenedMarkdownBuilder;

class JsonToMarkdownOperation
{

    private JsonToMarkdownValidator $validator;

    public function __construct()
    {
        $this->validator =
            new JsonToMarkdownValidator();
    }

  public function execute(
    JsonToMarkdownRequest $request
): JsonToMarkdownResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

    if (!empty($errors)) {

        return new JsonToMarkdownResult(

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

    return new JsonToMarkdownResult(

        false,

        "",

        [

            "JSON root must be an object or array."

        ]

    );

}

$zipPath =
    WRITEPATH .
    "exports/output_markdown.zip";

$helper =
    new JsonToMarkdownHelper();

$helper->convert(
    $decoded,
    $zipPath
);

return new JsonToMarkdownResult(
    true,
    $zipPath,
    []
);
}

}