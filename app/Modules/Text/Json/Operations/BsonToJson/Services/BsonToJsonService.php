<?php

namespace App\Modules\Text\Json\Operations\BsonToJson\Services;

use App\Modules\Text\Json\Operations\BsonToJson\DTO\BsonToJsonRequest;
use App\Modules\Text\Json\Operations\BsonToJson\BsonToJsonOperation;

class BsonToJsonService
{
    public function __construct(
        private BsonToJsonOperation $operation
    ) {
    }

    public function convert(
        BsonToJsonRequest $request
    ): string {

        return $this->operation->execute(
            $request
        );
    }
}