<?php

namespace App\Modules\Text\Json\Operations\JsonToGraphQL\Services;

use App\Modules\Text\Json\Operations\JsonToGraphQL\JsonToGraphQLOperation;
use App\Modules\Text\Json\Operations\JsonToGraphQL\DTO\JsonToGraphQLRequest;
use App\Modules\Text\Json\Operations\JsonToGraphQL\DTO\JsonToGraphQLResult;

class JsonToGraphQLService
{
    private JsonToGraphQLOperation $operation;

    public function __construct()
    {
        $this->operation = new JsonToGraphQLOperation();
    }

    public function convert(
        JsonToGraphQLRequest $request
    ): JsonToGraphQLResult
    {
        return $this->operation->execute($request);
    }
}