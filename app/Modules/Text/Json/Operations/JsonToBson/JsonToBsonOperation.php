<?php

namespace App\Modules\Text\Json\Operations\JsonToBson;

use App\Modules\Text\Json\Operations\JsonToBson\DTO\JsonToBsonRequest;
use App\Modules\Text\Json\Operations\JsonToBson\Validators\JsonToBsonValidator;
use App\Modules\Text\Json\Operations\JsonToBson\Helpers\JsonToBsonHelper;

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

        $content = trim($request->content);

        if ($content === '') {
            throw new \InvalidArgumentException(
                'JSON content cannot be empty.'
            );
        }

        /*
         * Validate JSON.
         */
        $validation = $this->validator->validate($content);

        if (!$validation['valid']) {
            throw new \InvalidArgumentException(
                implode("\n", $validation['errors'])
            );
        }

        /*
         * Convert JSON -> BSON.
         */
        return $this->helper->convert($content);
    }
}