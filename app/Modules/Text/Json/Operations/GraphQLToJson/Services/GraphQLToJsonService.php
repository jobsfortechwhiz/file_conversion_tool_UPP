<?php

namespace App\Modules\Text\Json\Operations\GraphQLToJson\Services;

use App\Modules\Text\Json\Operations\GraphQLToJson\GraphQLToJsonOperation;
use App\Modules\Text\Json\Operations\GraphQLToJson\DTO\GraphQLToJsonRequest;
use App\Modules\Text\Json\Operations\GraphQLToJson\DTO\GraphQLToJsonResult;

class GraphQLToJsonService
{
    private GraphQLToJsonOperation $operation;

    public function __construct()
    {
        $this->operation = new GraphQLToJsonOperation();
    }

    public function convert(
        GraphQLToJsonRequest $request
    ): GraphQLToJsonResult
    {
        return $this->operation->execute($request);
    }
}