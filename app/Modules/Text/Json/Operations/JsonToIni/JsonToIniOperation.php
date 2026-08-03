<?php

namespace App\Modules\Text\Json\Operations\JsonToIni;

use App\Modules\Text\Json\Helpers\JsonToIniHelper;

use App\Modules\Text\Json\Operations\JsonToIni\DTO\JsonToIniRequest;
use App\Modules\Text\Json\Operations\JsonToIni\DTO\JsonToIniResult;
use App\Modules\Text\Json\Operations\JsonToIni\Validators\JsonToIniValidator;

class JsonToIniOperation
{

    private JsonToIniValidator $validator;

    public function __construct()
    {
        $this->validator = new JsonToIniValidator();
    }

    public function execute(
        JsonToIniRequest $request
    ): JsonToIniResult
    {

        $errors =

            $this->validator->validate(

                $request->content

            );

        if (!empty($errors)) {

            return new JsonToIniResult(

                false,

                "",

                $errors

            );

        }

        

        $array = json_decode(

            $request->content,

            true

        );

        log_message('error', 'INPUT JSON:');
log_message('error', $request->content);

log_message('error', 'AFTER JSON_DECODE:');
log_message('error', print_r($array, true));

        $helper = new JsonToIniHelper();

        log_message(
    'error',
    print_r($array, true)
);

        $ini =

            $helper->convert($array);

        return new JsonToIniResult(

            true,

            $ini,

            []

        );

    }

}