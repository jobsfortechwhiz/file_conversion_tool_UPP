<?php

namespace App\Modules\Text\Json\Operations\MarkdownToJson\Services;

use App\Modules\Text\Json\Operations\MarkdownToJson\MarkdownToJsonOperation;
use App\Modules\Text\Json\Operations\MarkdownToJson\DTO\MarkdownToJsonRequest;
use App\Modules\Text\Json\Operations\MarkdownToJson\DTO\MarkdownToJsonResult;

class MarkdownToJsonService
{
    private MarkdownToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new MarkdownToJsonOperation();
    }

    public function convert(
    MarkdownToJsonRequest $request
): MarkdownToJsonResult
{
    return

        $this->operation

            ->execute($request);
}
}