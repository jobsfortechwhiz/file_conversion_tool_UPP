<?php

namespace App\Modules\Text\Json\Operations\RemoveDuplicateKeys;
use App\Modules\Text\Json\Helpers\JsonDuplicateKeyHelper;

use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\DTO\JsonRemoveDuplicateKeysRequest;

use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\DTO\JsonRemoveDuplicateKeysResult;

use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\Validators\JsonRemoveDuplicateKeysValidator;

class JsonRemoveDuplicateKeysOperation 
{
   private JsonRemoveDuplicateKeysValidator $validator;

public function __construct()
{
    $this->validator = new JsonRemoveDuplicateKeysValidator();
}

  public function execute(
    JsonRemoveDuplicateKeysRequest $request
): JsonRemoveDuplicateKeysResult
{
    $errors = $this->validator->validate($request->content);

    if (!empty($errors)) {

        return new JsonRemoveDuplicateKeysResult(
            success: false,
            cleanedContent: '',
            errors: $errors
        );

    }

    $helper = new JsonDuplicateKeyHelper();

    $cleaned = $helper->removeDuplicateKeys(
        $request->content
    );

    $decoded = json_decode($cleaned, true);

    $pretty = json_encode(

        $decoded,

        JSON_PRETTY_PRINT
        | JSON_UNESCAPED_UNICODE
        | JSON_UNESCAPED_SLASHES

    );

    return new JsonRemoveDuplicateKeysResult(

        success: true,

        cleanedContent: $pretty,

        errors: []

    );
}
}