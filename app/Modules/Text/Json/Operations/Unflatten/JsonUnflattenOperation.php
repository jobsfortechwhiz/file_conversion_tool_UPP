<?php

namespace App\Modules\Text\Json\Operations\Unflatten;

use App\Modules\Text\Json\Helpers\JsonUnflattenHelper;

use App\Modules\Text\Json\Operations\Unflatten\DTO\JsonUnflattenRequest;
use App\Modules\Text\Json\Operations\Unflatten\DTO\JsonUnflattenResult;
use App\Modules\Text\Json\Operations\Unflatten\Validators\JsonUnflattenValidator;

class JsonUnflattenOperation
{
    private JsonUnflattenValidator $validator;

    public function __construct()
    {
        $this->validator=new JsonUnflattenValidator();
    }

public function execute(
    JsonUnflattenRequest $request
): JsonUnflattenResult
{
    $errors =

        $this->validator->validate(
            $request->content
        );

    if (!empty($errors)) {

        return new JsonUnflattenResult(

            false,

            '',

            $errors

        );

    }

    $decoded = json_decode(

        $request->content,

        true

    );

    $helper =

        new JsonUnflattenHelper();

    $nested =

        $helper->unflatten($decoded);

    return new JsonUnflattenResult(

        true,

        json_encode(

            $nested,

            JSON_PRETTY_PRINT

            |

            JSON_UNESCAPED_UNICODE

            |

            JSON_UNESCAPED_SLASHES

        ),

        []

    );
}

}