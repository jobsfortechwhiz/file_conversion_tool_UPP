<?php

namespace App\Modules\Text\Json\Operations\JavaScriptToJson\Services;

use App\Modules\Text\Json\Operations\JavaScriptToJson\DTO\JavaScriptToJsonRequest;
use App\Modules\Text\Json\Operations\JavaScriptToJson\JavaScriptToJsonOperation;

class JavaScriptToJsonService
{
    public function __construct(
        private JavaScriptToJsonOperation $operation
    ) {
    }

    public function convert(
        JavaScriptToJsonRequest $request
    ): string {

        return $this->operation->execute(
            $request
        );
    }
}