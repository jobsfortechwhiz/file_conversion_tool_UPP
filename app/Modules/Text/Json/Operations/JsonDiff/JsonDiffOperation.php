<?php

namespace App\Modules\Text\Json\Operations\JsonDiff;

use App\Modules\Text\Json\Helpers\JsonDiffHelper;
use App\Modules\Text\Json\Helpers\SummaryHelper;

use App\Modules\Text\Json\Operations\JsonDiff\DTO\JsonDiffRequest;
use App\Modules\Text\Json\Operations\JsonDiff\DTO\JsonDiffResult;
use App\Modules\Text\Json\Operations\JsonDiff\Validators\JsonDiffValidator;

class JsonDiffOperation
{
    private JsonDiffValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonDiffValidator();
    }

public function execute(
    JsonDiffRequest $request
): JsonDiffResult
{
    $errors = $this->validator->validate(

        $request->leftContent,

        $request->rightContent

    );

    if (!empty($errors)) {

        return new JsonDiffResult(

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

    $helper = new JsonDiffHelper();

    $differences = $helper->compare(

        $left,

        $right

    );

   $summaryHelper = new SummaryHelper();

$summary = $summaryHelper->buildSummary(
    'diff',
    $differences
);
    return new JsonDiffResult(

        true,

        $differences,
        $summary,

        []

    );
}
}