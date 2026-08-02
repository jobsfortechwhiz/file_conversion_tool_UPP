<?php

namespace App\Modules\Text\Json\Operations\JsonToBase64\Services;

use App\Modules\Text\Json\Operations\JsonToBase64\JsonToBase64Operation;
use App\Modules\Text\Json\Operations\JsonToBase64\DTO\JsonToBase64Request;
use App\Modules\Text\Json\Operations\JsonToBase64\DTO\JsonToBase64Result;

class JsonToBase64Service
{
    private JsonToBase64Operation $operation;

    public function __construct()
    {
        $this->operation = new JsonToBase64Operation();
    }

    public function convert(
        JsonToBase64Request $request
    ): JsonToBase64Result
    {
        return $this->operation->execute($request);
    }
}