<?php

namespace App\Modules\Text\Json\Operations\CSharpToJson;

use App\Modules\Text\Json\Helpers\CSharpToJsonHelper;
use App\Modules\Text\Json\Operations\CSharpToJson\DTO\CSharpToJsonRequest;
use App\Modules\Text\Json\Operations\CSharpToJson\Validators\CSharpToJsonValidator;

class CSharpToJsonOperation
{
    public function __construct(
        private CSharpToJsonValidator $validator,
        private CSharpToJsonHelper $helper
    ) {
    }

    public function execute(
        CSharpToJsonRequest $request
    ): string {

        $validation =
            $this->validator->validate(
                $request->content
            );

        if (!$validation['valid']) {

            throw new \InvalidArgumentException(
                implode(
                    "\n",
                    $validation['errors']
                )
            );
        }

        return $this->helper->convert(
            $request->content
        );
    }
}