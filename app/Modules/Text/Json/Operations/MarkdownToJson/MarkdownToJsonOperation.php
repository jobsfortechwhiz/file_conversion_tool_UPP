<?php

namespace App\Modules\Text\Json\Operations\MarkdownToJson;

//use App\Modules\Shared\Helpers\MarkdownToJsonHelper;

use App\Modules\Text\Json\Operations\MarkdownToJson\DTO\MarkdownToJsonRequest;
use App\Modules\Text\Json\Operations\MarkdownToJson\DTO\MarkdownToJsonResult;
use App\Modules\Text\Json\Operations\MarkdownToJson\Validators\MarkdownToJsonValidator;
use App\Modules\Text\Json\Helpers\MarkdownToJsonHelper;
use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\Services\MarkdownToJsonService;

class MarkdownToJsonOperation
{
    private MarkdownToJsonValidator $validator;

    public function __construct()
    {
        $this->validator = new MarkdownToJsonValidator();
    }

    public function execute(
    MarkdownToJsonRequest $request
): MarkdownToJsonResult
{
    $errors =

        $this->validator

            ->validate(

                $request->content

            );

    if (!empty($errors)) {

        return new MarkdownToJsonResult(

            false,

            '',

            $errors

        );

    }
log_message('debug', $request->content);
    $helper =

        new MarkdownToJsonHelper();

    $array =

        $helper->convert(

            $request->content

        );

    return new MarkdownToJsonResult(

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