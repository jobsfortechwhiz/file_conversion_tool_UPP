<?php

namespace App\Modules\Text\Json\Operations\Unescape;

use App\Modules\Text\Json\Operations\Unescape\DTO\JsonUnescapeRequest;
use App\Modules\Text\Json\Operations\Unescape\DTO\JsonUnescapeResult;
use App\Modules\Text\Json\Operations\Unescape\Validators\JsonUnescapeValidator;

class JsonUnescapeOperation 
{
    private JsonUnescapeValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonUnescapeValidator();
    }

    public function execute(JsonUnescapeRequest $request): JsonUnescapeResult
    {
        $unescaped = stripslashes($request->content);

$errors = $this->validator->validate($unescaped);

if (!empty($errors)) {

    return new JsonUnescapeResult(
        false,
        '',
        $errors
    );

}
return new JsonUnescapeResult(
    true,
    $unescaped,
    []
);


    }
}