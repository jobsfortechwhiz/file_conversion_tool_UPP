<?php

namespace App\Modules\Text\Json\Operations\HclToJson;

use App\Modules\Text\Json\Helpers\HclToJsonHelper;
use App\Modules\Text\Json\Operations\HclToJson\DTO\HclToJsonRequest;
use App\Modules\Text\Json\Operations\HclToJson\DTO\HclToJsonResult;
use App\Modules\Text\Json\Operations\HclToJson\Validators\HclToJsonValidator;

class HclToJsonOperation
{

    private HclToJsonValidator $validator;

    public function __construct()
    {

        $this->validator =

            new HclToJsonValidator();

    }

    public function execute(

        HclToJsonRequest $request

    ): HclToJsonResult
    {

        $errors =

            $this->validator->validate(

                $request->content

            );

        if (!empty($errors)) {

            return new HclToJsonResult(

                false,

                "",

                $errors

            );

        }

        $helper =

            new HclToJsonHelper();

        $array =

            $helper->convert(

                $request->content

            );

        return new HclToJsonResult(

            true,

            json_encode(

                $array,

                JSON_PRETTY_PRINT |

                JSON_UNESCAPED_SLASHES |

                JSON_UNESCAPED_UNICODE

            ),

            []

        );

    }

}