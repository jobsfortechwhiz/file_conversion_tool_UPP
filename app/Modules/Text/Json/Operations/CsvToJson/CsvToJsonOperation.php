<?php

namespace App\Modules\Text\Json\Operations\CsvToJson;

//use App\Modules\Shared\Helpers\CsvToJsonHelper;

use App\Modules\Text\Json\Operations\CsvToJson\DTO\CsvToJsonRequest;
use App\Modules\Text\Json\Operations\CsvToJson\DTO\CsvToJsonResult;
use App\Modules\Text\Json\Operations\CsvToJson\Validators\CsvToJsonValidator;
use App\Modules\Text\Json\Helpers\CsvToJsonHelper;
use App\Modules\Text\Json\Operations\RemoveDuplicateKeys\Services\CsvToJsonService;

class CsvToJsonOperation
{
    private CsvToJsonValidator $validator;

    public function __construct()
    {
        $this->validator = new CsvToJsonValidator();
    }

    public function execute(
    CsvToJsonRequest $request
): CsvToJsonResult
{
    $errors =

        $this->validator

            ->validate(

                $request->content

            );

    if (!empty($errors)) {

        return new CsvToJsonResult(

            false,

            '',

            $errors

        );

    }
log_message('debug', $request->content);
    $helper =

        new CsvToJsonHelper();

    $array =

        $helper->convert(

            $request->content

        );

    return new CsvToJsonResult(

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