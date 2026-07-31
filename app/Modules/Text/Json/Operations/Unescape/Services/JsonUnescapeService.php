<?php

namespace App\Modules\Text\Json\Operations\Unescape\Services;

use App\Modules\Text\Json\Operations\Unescape\DTO\JsonUnescapeRequest;
use App\Modules\Text\Json\Operations\Unescape\DTO\JsonUnescapeResult;
use App\Modules\Text\Json\Operations\Unescape\JsonUnescapeOperation;

class JsonUnescapeService
{
    private JsonUnescapeOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonUnescapeOperation();
    }

    public function Unescape(JsonUnescapeRequest $request): JsonUnescapeResult
    {
        return $this->operation->execute($request);
    }
}