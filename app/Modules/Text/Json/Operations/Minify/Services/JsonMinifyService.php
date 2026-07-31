<?php

namespace App\Modules\Text\Json\Operations\Minify\Services;

use App\Modules\Text\Json\Operations\Minify\DTO\JsonMinifyRequest;
use App\Modules\Text\Json\Operations\Minify\DTO\JsonMinifyResult;
use App\Modules\Text\Json\Operations\Minify\JsonMinifyOperation;

class JsonMinifyService
{
    private JsonMinifyOperation $operation;

    public function __construct()
    {
       $this->operation = new JsonMinifyOperation();
    }

   public function minify(
    JsonMinifyRequest $request
): JsonMinifyResult {

    return $this->operation->execute($request);

}
}