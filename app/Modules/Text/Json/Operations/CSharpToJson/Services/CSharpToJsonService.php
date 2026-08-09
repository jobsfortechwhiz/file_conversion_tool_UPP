<?php

namespace App\Modules\Text\Json\Operations\CSharpToJson\Services;

use App\Modules\Text\Json\Operations\CSharpToJson\DTO\CSharpToJsonRequest;
use App\Modules\Text\Json\Operations\CSharpToJson\CSharpToJsonOperation;

class CSharpToJsonService
{
    public function __construct(
        private CSharpToJsonOperation $operation
    ) {
    }

    public function convert(
        CSharpToJsonRequest $request
    ): string {

        return $this->operation->execute(
            $request
        );
    }
}