<?php

namespace App\Modules\Text\Json\Operations\HtmlToJson\Services;

use App\Modules\Text\Json\Operations\HtmlToJson\HtmlToJsonOperation;
use App\Modules\Text\Json\Operations\HtmlToJson\DTO\HtmlToJsonRequest;
use App\Modules\Text\Json\Operations\HtmlToJson\DTO\HtmlToJsonResult;

class HtmlToJsonService
{
    private HtmlToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new HtmlToJsonOperation();
    }

    public function convert(
    HtmlToJsonRequest $request
): HtmlToJsonResult
{
    return

        $this->operation

            ->execute($request);
}
}