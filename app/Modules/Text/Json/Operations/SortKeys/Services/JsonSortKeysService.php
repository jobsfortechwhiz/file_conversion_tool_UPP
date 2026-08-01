<?php

namespace App\Modules\Text\Json\Operations\SortKeys\Services;

use App\Modules\Text\Json\Operations\SortKeys\JsonSortKeysOperation;


use App\Modules\Text\Json\Operations\SortKeys\DTO\JsonSortKeysRequest;
use App\Modules\Text\Json\Operations\SortKeys\DTO\JsonSortKeysResult;

class JsonSortKeysService
{
   private JsonSortKeysOperation $operation;

    public function __construct()
    {
       $this->operation = new JsonSortKeysOperation();
    }

public function sortKeys(JsonSortKeysRequest $request): JsonSortKeysResult
    {
        return $this->operation->execute($request);
    }
    
}