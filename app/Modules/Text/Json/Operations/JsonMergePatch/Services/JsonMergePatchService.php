<?php

namespace App\Modules\Text\Json\Operations\JsonMergePatch\Services;

use App\Modules\Text\Json\Operations\JsonMergePatch\JsonMergePatchOperation;

use App\Modules\Text\Json\Operations\JsonMergePatch\DTO\JsonMergePatchRequest;

use App\Modules\Text\Json\Operations\JsonMergePatch\DTO\JsonMergePatchResult;

class JsonMergePatchService
{

    private JsonMergePatchOperation $operation;

    public function __construct()
    {

        $this->operation =

            new JsonMergePatchOperation();

    }

    public function generate(

        JsonMergePatchRequest $request

    ): JsonMergePatchResult
    {

        return

            $this->operation

                ->execute($request);

    }

}