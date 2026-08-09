<?php

namespace App\Modules\Text\Json\Operations\JsonToJavaScript\Services;

use App\Modules\Text\Json\Operations\JsonToJavaScript\DTO\JsonToJavaScriptRequest;
use App\Modules\Text\Json\Operations\JsonToJavaScript\JsonToJavaScriptOperation;

class JsonToJavaScriptService
{
    public function __construct(
        private JsonToJavaScriptOperation $operation
    ) {
    }

    public function convert(
        JsonToJavaScriptRequest $request
    ): string {

        return $this->operation->execute(
            $request
        );
    }
}