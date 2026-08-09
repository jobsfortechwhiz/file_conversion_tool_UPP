<?php

namespace App\Modules\Text\Json\Operations\TypeScriptToJson\Services;

use App\Modules\Text\Json\Operations\TypeScriptToJson\DTO\TypeScriptToJsonRequest;
use App\Modules\Text\Json\Operations\TypeScriptToJson\TypeScriptToJsonOperation;

class TypeScriptToJsonService
{
    public function __construct(
        private TypeScriptToJsonOperation $operation
    ) {
    }

    public function convert(
        TypeScriptToJsonRequest $request
    ): string {

        return $this->operation->execute(
            $request
        );
    }
}