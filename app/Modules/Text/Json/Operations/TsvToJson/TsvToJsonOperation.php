<?php

namespace App\Modules\Text\Json\Operations\TsvToJson;

//use App\Modules\Shared\Helpers\TsvToJsonHelper;

use App\Modules\Text\Json\Operations\TsvToJson\DTO\TsvToJsonRequest;
use App\Modules\Text\Json\Operations\TsvToJson\DTO\TsvToJsonResult;
use App\Modules\Text\Json\Operations\TsvToJson\Validators\TsvToJsonValidator;
use App\Modules\Text\Json\Helpers\TsvToJsonHelper;
use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\Services\TsvToJsonService;

class TsvToJsonOperation
{
    private TsvToJsonValidator $validator;

    public function __construct()
    {
        $this->validator = new TsvToJsonValidator();
    }

    public function execute(
    TsvToJsonRequest $request
): TsvToJsonResult
{
    $errors =

        $this->validator

            ->validate(

                $request->content

            );

    if (!empty($errors)) {

        return new TsvToJsonResult(

            false,

            '',

            $errors

        );

    }
log_message('debug', $request->content);
    $helper =

        new TsvToJsonHelper();

    $array =

        $helper->convert(

            $request->content

        );

    return new TsvToJsonResult(

        true,

        json_encode(

            $array,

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