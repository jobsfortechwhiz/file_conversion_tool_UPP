<?php

namespace App\Modules\Text\Json\Operations\IniToJson;

use App\Modules\Text\Json\Helpers\IniToJsonHelper;

use App\Modules\Text\Json\Operations\IniToJson\DTO\IniToJsonRequest;
use App\Modules\Text\Json\Operations\IniToJson\DTO\IniToJsonResult;
use App\Modules\Text\Json\Operations\IniToJson\Validators\IniToJsonValidator;

class IniToJsonOperation
{

    private IniToJsonValidator $validator;

    public function __construct()
    {
        $this->validator =

            new IniToJsonValidator();
    }

    public function execute(
        IniToJsonRequest $request
    ): IniToJsonResult
    {

        $errors =

            $this->validator->validate(

                $request->content

            );

        if (!empty($errors)) {

            return new IniToJsonResult(

                false,

                "",

                $errors

            );

        }

        $helper =

            new IniToJsonHelper();

        $array =

            $helper->convert(

                $request->content

            );

        return new IniToJsonResult(

            true,

            json_encode(

                $array,

                JSON_PRETTY_PRINT |

                JSON_UNESCAPED_UNICODE |

                JSON_UNESCAPED_SLASHES

            ),

            []

        );

    }

}