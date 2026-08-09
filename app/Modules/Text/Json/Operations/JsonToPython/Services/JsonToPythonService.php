<?php

namespace App\Modules\Text\Json\Operations\JsonToPython\Services;

use App\Modules\Text\Json\Operations\JsonToPython\DTO\JsonToPythonRequest;
use App\Modules\Text\Json\Operations\JsonToPython\JsonToPythonOperation;

class JsonToPythonService
{
    public function __construct(
        private JsonToPythonOperation $operation
    ) {
    }

    public function convert(
        JsonToPythonRequest $request
    ): string {

        return $this->operation->execute(
            $request
        );
    }
}