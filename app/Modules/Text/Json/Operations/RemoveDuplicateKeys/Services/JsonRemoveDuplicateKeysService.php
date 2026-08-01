<?php

namespace App\Modules\Text\Json\Operations\RemoveDuplicateKeys\Services;

use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\JsonRemoveDuplicateKeysOperation;
use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\DTO\JsonRemoveDuplicateKeysRequest;
use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\DTO\JsonRemoveDuplicateKeysResult;

class JsonRemoveDuplicateKeysService
{
    private JsonRemoveDuplicateKeysOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonRemoveDuplicateKeysOperation();
    }

    public function removeDuplicateKeys(
        JsonRemoveDuplicateKeysRequest $request
    ): JsonRemoveDuplicateKeysResult
    {
        return $this->operation->execute($request);
    }
}