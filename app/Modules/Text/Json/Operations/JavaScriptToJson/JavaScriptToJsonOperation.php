<?php

namespace App\Modules\Text\Json\Operations\JavaScriptToJson;

use App\Modules\Text\Json\Operations\JavaScriptToJson\DTO\JavaScriptToJsonRequest;
use App\Modules\Text\Json\Operations\JavaScriptToJson\Validators\JavaScriptToJsonValidator;
use App\Modules\Text\Json\Helpers\JavaScriptToJsonHelper;

class JavaScriptToJsonOperation
{
    public function __construct(
        private JavaScriptToJsonValidator $validator,
        private JavaScriptToJsonHelper $helper
    ) {
    }

    public function execute(
        JavaScriptToJsonRequest $request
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