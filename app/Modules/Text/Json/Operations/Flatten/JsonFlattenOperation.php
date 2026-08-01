<?php

namespace App\Modules\Text\Json\Operations\Flatten;

use App\Modules\Text\Json\Helpers\JsonFlattenHelper;

use App\Modules\Text\Json\Operations\Flatten\DTO\JsonFlattenRequest;
use App\Modules\Text\Json\Operations\Flatten\DTO\JsonFlattenResult;
use App\Modules\Text\Json\Operations\Flatten\Validators\JsonFlattenValidator;

class JsonFlattenOperation
{

    private JsonFlattenValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonFlattenValidator();
    }

  public function execute(

    JsonFlattenRequest $request

): JsonFlattenResult
{

    $errors =

        $this->validator

            ->validate(

                $request->content

            );

    if (!empty($errors)) {

        return new JsonFlattenResult(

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

        new JsonFlattenHelper();

    $flattened =

        $helper->flatten(

            $decoded

        );

    return new JsonFlattenResult(

        true,

        json_encode(

            $flattened,

            JSON_PRETTY_PRINT

            |

            JSON_UNESCAPED_SLASHES

            |

            JSON_UNESCAPED_UNICODE

        ),

        []

    );

}

}