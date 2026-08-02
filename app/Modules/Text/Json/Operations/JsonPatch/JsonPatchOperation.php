<?php

namespace App\Modules\Text\Json\Operations\JsonPatch;

use App\Modules\Text\Json\Helpers\JsonDiffHelper;
use App\Modules\Text\Json\Helpers\JsonPatchHelper;
use App\Modules\Text\Json\Helpers\SummaryHelper;
use App\Modules\Text\Json\Operations\JsonPatch\DTO\JsonPatchRequest;
use App\Modules\Text\Json\Operations\JsonPatch\DTO\JsonPatchResult;
use App\Modules\Text\Json\Operations\JsonPatch\Validators\JsonPatchValidator;

class JsonPatchOperation
{
    private JsonPatchValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonPatchValidator();
    }

public function execute(
    JsonPatchRequest $request
): JsonPatchResult
{
    $errors = $this->validator->validate(

        $request->leftContent,

        $request->rightContent

    );

    if (!empty($errors)) {

        return new JsonPatchResult(

            false,

            [],

            $errors

        );

    }

    $left = json_decode(

        $request->leftContent,

        true

    );

    $right = json_decode(

        $request->rightContent,

        true

    );

    /*
    Reuse JsonPatchHelper
    */

   /*
Generate differences first
*/

$diffHelper = new JsonDiffHelper();

$differences = $diffHelper->compare(
    $left,
    $right
);


/*
Build RFC6902 Patch
*/

$patchHelper = new JsonPatchHelper();

$patch = $patchHelper->build(
    $differences
);
$summaryHelper = new SummaryHelper();

$summary = $summaryHelper->buildSummary(
    'patch',
    $patch
);
    return new JsonPatchResult(

        true,

        $patch,
        $summary,

        []

    );
}
}