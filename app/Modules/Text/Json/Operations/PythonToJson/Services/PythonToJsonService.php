<?php

namespace App\Modules\Text\Json\Operations\PythonToJson\Services;

use App\Modules\Text\Json\Operations\PythonToJson\DTO\PythonToJsonRequest;
use App\Modules\Text\Json\Operations\PythonToJson\PythonToJsonOperation;

class PythonToJsonService
{
    public function __construct(
        private PythonToJsonOperation $operation
    ) {
    }

    public function convert(
        PythonToJsonRequest $request
    ): string {

        return $this->operation->execute(
            $request
        );
    }
}