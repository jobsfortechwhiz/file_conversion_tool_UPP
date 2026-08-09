<?php

namespace App\Modules\Text\Json\Operations\JsonToPython;

use App\Modules\Text\Json\Operations\JsonToPython\DTO\JsonToPythonRequest;
use App\Modules\Text\Json\Helpers\JsonToPythonHelper;
use App\Modules\Text\Json\Operations\JsonToPython\Validators\JsonToPythonValidator;

class JsonToPythonOperation
{
    public function __construct(
        private JsonToPythonValidator $validator,
        private JsonToPythonHelper $helper
    ) {
    }

    public function execute(
        JsonToPythonRequest $request
    ): string {

        $validation = $this->validator->validate(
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