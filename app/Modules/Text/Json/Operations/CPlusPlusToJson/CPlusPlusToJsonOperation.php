<?php

namespace App\Modules\Text\Json\Operations\CPlusPlusToJson;

use App\Modules\Text\Json\Helpers\CPlusPlusToJsonHelper;
use App\Modules\Text\Json\Operations\CPlusPlusToJson\DTO\CPlusPlusToJsonRequest;
use App\Modules\Text\Json\Operations\CPlusPlusToJson\DTO\CPlusPlusToJsonResult;
use App\Modules\Text\Json\Operations\CPlusPlusToJson\Validators\CPlusPlusToJsonValidator;

class CPlusPlusToJsonOperation
{
    public function __construct(
        private CPlusPlusToJsonValidator $validator,
        private CPlusPlusToJsonHelper $helper
    ) {
    }

    public function execute(
        CPlusPlusToJsonRequest $request
    ): CPlusPlusToJsonResult {

        $this->validator->validate($request->content);

        $json = $this->helper->convert(
            $request->content
        );

        return new CPlusPlusToJsonResult(
            success: true,
            jsonContent: $json,
            errors: []
        );
    }
}