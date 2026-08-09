<?php

namespace App\Modules\Text\Json\Operations\JsonToTypeScript;

use App\Modules\Text\Json\Helpers\JsonToTypeScriptHelper;
use App\Modules\Text\Json\Operations\JsonToTypeScript\DTO\JsonToTypeScriptRequest;
use App\Modules\Text\Json\Operations\JsonToTypeScript\Validators\JsonToTypeScriptValidator;

class JsonToTypeScriptOperation
{
    public function __construct(
        private JsonToTypeScriptValidator $validator,
        private JsonToTypeScriptHelper $helper
    ) {
    }

    public function execute(
        JsonToTypeScriptRequest $request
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