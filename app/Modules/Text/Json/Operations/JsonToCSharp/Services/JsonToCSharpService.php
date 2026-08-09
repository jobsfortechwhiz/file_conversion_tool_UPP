<?php

namespace App\Modules\Text\Json\Operations\JsonToCSharp\Services;

use App\Modules\Text\Json\Operations\JsonToCSharp\DTO\JsonToCSharpRequest;
use App\Modules\Text\Json\Operations\JsonToCSharp\JsonToCSharpOperation;

class JsonToCSharpService
{
    public function __construct(
        private JsonToCSharpOperation $operation
    ) {
    }

    public function convert(
        JsonToCSharpRequest $request
    ): string {

        return $this->operation->execute(
            $request
        );
    }
}