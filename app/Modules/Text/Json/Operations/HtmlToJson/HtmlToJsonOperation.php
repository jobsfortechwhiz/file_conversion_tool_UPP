<?php

namespace App\Modules\Text\Json\Operations\HtmlToJson;

//use App\Modules\Shared\Helpers\HtmlToJsonHelper;

use App\Modules\Text\Json\Operations\HtmlToJson\DTO\HtmlToJsonRequest;
use App\Modules\Text\Json\Operations\HtmlToJson\DTO\HtmlToJsonResult;
use App\Modules\Text\Json\Operations\HtmlToJson\Validators\HtmlToJsonValidator;
use App\Modules\Text\Json\Helpers\HtmlToJsonHelper;
use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\Services\HtmlToJsonService;

class HtmlToJsonOperation
{
    private HtmlToJsonValidator $validator;

    public function __construct()
    {
        $this->validator = new HtmlToJsonValidator();
    }

    public function execute(
    HtmlToJsonRequest $request
): HtmlToJsonResult
{
    $errors =

        $this->validator

            ->validate(

                $request->content

            );

    if (!empty($errors)) {

        return new HtmlToJsonResult(

            false,

            '',

            $errors

        );

    }
log_message('debug', $request->content);
    $helper =

        new HtmlToJsonHelper();

    $array =

        $helper->convert(

            $request->content

        );

    return new HtmlToJsonResult(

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