<?php

namespace App\Modules\Text\Json\Operations\JsonToCSharp;

use App\Modules\Text\Json\Helpers\JsonToCSharpHelper;
use App\Modules\Text\Json\Operations\JsonToCSharp\DTO\JsonToCSharpRequest;
use App\Modules\Text\Json\Operations\JsonToCSharp\Validators\JsonToCSharpValidator;

class JsonToCSharpOperation
{
    public function __construct(
        private JsonToCSharpValidator $validator,
        private JsonToCSharpHelper $helper
    ) {
    }

    public function execute(
        JsonToCSharpRequest $request
    ): string {

        $validation =
            $this->validator->validate(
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