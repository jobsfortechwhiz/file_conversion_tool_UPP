<?php

namespace App\Modules\Text\Json\Operations\JsonMerge;

use App\Modules\Text\Json\Helpers\JsonDiffHelper;
use App\Modules\Text\Json\Helpers\JsonMergeHelper;
use App\Modules\Text\Json\Helpers\SummaryHelper;

use App\Modules\Text\Json\Operations\JsonMerge\DTO\JsonMergeRequest;
use App\Modules\Text\Json\Operations\JsonMerge\DTO\JsonMergeResult;
use App\Modules\Text\Json\Operations\JsonMerge\Validators\JsonMergeValidator;

class JsonMergeOperation
{
    private JsonMergeValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonMergeValidator();
    }

public function execute(
    JsonMergeRequest $request
): JsonMergeResult
{

    $errors = $this->validator->validate(

        $request->leftContent,

        $request->rightContent

    );

    if (!empty($errors)) {

        return new JsonMergeResult(

            false,
    '',
    [],
    $errors

        );

    }

   $left =
json_decode(
$request->leftContent,
true
);

$right =
json_decode(
$request->rightContent,
true
);

$diffHelper =
new JsonDiffHelper();

$differences =
$diffHelper->compare(
$left,
$right
);

$summaryHelper =
new SummaryHelper();

$summary =
$summaryHelper->buildSummary(
$differences
);

$helper = new JsonMergeHelper();

$mergedArray = $helper->merge(
    $left,
    $right
);

$mergedJson = json_encode(
    $mergedArray,
    JSON_PRETTY_PRINT
    | JSON_UNESCAPED_UNICODE
    | JSON_UNESCAPED_SLASHES
);

$summaryHelper = new SummaryHelper();

$summary = $summaryHelper->buildSummary(
    'merge',
    $mergedArray
);

return new JsonMergeResult(
    true,
    $mergedJson,
    $summary,
    []
);

}
}