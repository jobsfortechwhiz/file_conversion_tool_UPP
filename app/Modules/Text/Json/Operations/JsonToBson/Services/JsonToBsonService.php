<?php

namespace App\Modules\Text\Json\Operations\JsonToBson\Services;

use App\Modules\Text\Json\Operations\JsonToBson\DTO\JsonToBsonRequest;
use App\Modules\Text\Json\Operations\JsonToBson\JsonToBsonOperation;

class JsonToBsonService
{
    public function __construct(
        private JsonToBsonOperation $operation
    ) {
    }

    public function convert(
        JsonToBsonRequest $request
    ): string {

        return $this->operation->execute(
            $request
        );
    }
}