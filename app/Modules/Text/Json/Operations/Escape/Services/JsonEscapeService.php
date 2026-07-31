<?php

namespace App\Modules\Text\Json\Operations\Escape\Services;

use App\Modules\Text\Json\Operations\Escape\DTO\JsonEscapeRequest;
use App\Modules\Text\Json\Operations\Escape\DTO\JsonEscapeResult;
use App\Modules\Text\Json\Operations\Escape\JsonEscapeOperation;

class JsonEscapeService
{
    private JsonEscapeOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonEscapeOperation();
    }

    public function Escape(JsonEscapeRequest $request): JsonEscapeResult
    {
        return $this->operation->execute($request);
    }
}