<?php

namespace App\Modules\Text\Json\Operations\JsonToTypeScript\Services;

use App\Modules\Text\Json\Operations\JsonToTypeScript\DTO\JsonToTypeScriptRequest;
use App\Modules\Text\Json\Operations\JsonToTypeScript\JsonToTypeScriptOperation;

class JsonToTypeScriptService
{
    public function __construct(
        private JsonToTypeScriptOperation $operation
    ) {
    }

    public function convert(
        JsonToTypeScriptRequest $request
    ): string {

        return $this->operation->execute(
            $request
        );
    }
}