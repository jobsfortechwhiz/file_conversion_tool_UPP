<?php

namespace App\Modules\Text\Json\Operations\PythonToJson;

use App\Modules\Text\Json\Helpers\PythonToJsonHelper;
use App\Modules\Text\Json\Operations\PythonToJson\DTO\PythonToJsonRequest;
use App\Modules\Text\Json\Operations\PythonToJson\Validators\PythonToJsonValidator;

class PythonToJsonOperation
{
    public function __construct(
        private PythonToJsonValidator $validator,
        private PythonToJsonHelper $helper
    ) {
    }

    public function execute(
        PythonToJsonRequest $request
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