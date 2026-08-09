<?php

namespace App\Modules\Text\Json\Operations\JsonToJavaClass\Services;

use App\Modules\Text\Json\Operations\JsonToJavaClass\JsonToJavaClassOperation;
use App\Modules\Text\Json\Operations\JsonToJavaClass\DTO\JsonToJavaClassRequest;

class JsonToJavaClassService
{
    private JsonToJavaClassOperation $operation;

    public function __construct(
        JsonToJavaClassOperation $operation
    ) {
        $this->operation = $operation;
    }

    public function convert(
        JsonToJavaClassRequest $request
    ): string {
        return $this->operation->execute($request);
    }
}