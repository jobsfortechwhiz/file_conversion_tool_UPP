<?php

namespace App\Modules\Text\Json\Operations\JsonToJavaScript;

use App\Modules\Text\Json\Helpers\JsonToJavaScriptHelper;
use App\Modules\Text\Json\Operations\JsonToJavaScript\DTO\JsonToJavaScriptRequest;
use App\Modules\Text\Json\Operations\JsonToJavaScript\Validators\JsonToJavaScriptValidator;

class JsonToJavaScriptOperation
{
    public function __construct(
        private JsonToJavaScriptValidator $validator,
        private JsonToJavaScriptHelper $helper
    ) {
    }

    public function execute(
        JsonToJavaScriptRequest $request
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