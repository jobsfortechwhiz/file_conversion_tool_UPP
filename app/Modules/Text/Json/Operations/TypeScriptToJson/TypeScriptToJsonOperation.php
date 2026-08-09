<?php

namespace App\Modules\Text\Json\Operations\TypeScriptToJson;

use App\Modules\Text\Json\Helpers\TypeScriptToJsonHelper;
use App\Modules\Text\Json\Operations\TypeScriptToJson\DTO\TypeScriptToJsonRequest;
use App\Modules\Text\Json\Operations\TypeScriptToJson\Validators\TypeScriptToJsonValidator;

class TypeScriptToJsonOperation
{
    public function __construct(
        private TypeScriptToJsonValidator $validator,
        private TypeScriptToJsonHelper $helper
    ) {
    }

    public function execute(
        TypeScriptToJsonRequest $request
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