<?php

namespace App\Modules\Text\Json\Operations\JsonMergePatch;

use App\Modules\Text\Json\Helpers\JsonDiffHelper;
use App\Modules\Text\Json\Helpers\JsonMergePatchHelper;
use App\Modules\Text\Json\Helpers\SummaryHelper;

use App\Modules\Text\Json\Operations\JsonMergePatch\DTO\JsonMergePatchRequest;
use App\Modules\Text\Json\Operations\JsonMergePatch\DTO\JsonMergePatchResult;
use App\Modules\Text\Json\Operations\JsonMergePatch\Validators\JsonMergePatchValidator;

class JsonMergePatchOperation
{
    private JsonMergePatchValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonMergePatchValidator();
    }

public function execute(
    JsonMergePatchRequest $request
): JsonMergePatchResult
{

    $errors = $this->validator->validate(

        $request->leftContent,

        $request->rightContent

    );

    if (!empty($errors)) {

        return new JsonMergePatchResult(

            false,

            [],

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
$diffHelper = new JsonDiffHelper();

$differences = $diffHelper->compare(
    $left,
    $right
);
    $helper = new JsonMergePatchHelper();

    $MergePatch = $helper->build(
        $left,
        $right
    );

    $summaryHelper =
new SummaryHelper();

$summary = $summaryHelper->buildSummary(
    'mergePatch',
    $MergePatch
);
    return new JsonMergePatchResult(

        true,

        $MergePatch,

        $summary,

        []

    );

}
}