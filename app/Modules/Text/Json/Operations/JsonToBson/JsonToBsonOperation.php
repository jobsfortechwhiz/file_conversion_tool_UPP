<?php

namespace App\Modules\Text\Json\Operations\JsonToBson;

use App\Modules\Text\Json\Operations\JsonToBson\DTO\JsonToBsonRequest;
use App\Modules\Text\Json\Operations\JsonToBson\Validators\JsonToBsonValidator;
use App\Modules\Text\Json\Helpers\JsonToBsonHelper;

class JsonToBsonOperation
{
    public function __construct(
        private JsonToBsonValidator $validator,
        private JsonToBsonHelper $helper
    ) {
    }
public function execute(
    JsonToBsonRequest $request
): string {

    $validation = $this->validator->validate(
        $request->content
    );

    if (!$validation['valid']) {
        throw new \InvalidArgumentException(
            implode("\n", $validation['errors'])
        );
    }

    return $this->helper->convert(
        $request->content
    );
}
}