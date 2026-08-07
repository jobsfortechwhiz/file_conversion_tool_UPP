<?php

namespace App\Modules\Text\Json\Operations\TsvToJson\Services;

use App\Modules\Text\Json\Operations\TsvToJson\DTO\TsvToJsonRequest;

use App\Modules\Text\Json\Operations\TsvToJson\TsvToJsonOperation;

class TsvToJsonService
{

    public function convert(
        TsvToJsonRequest $request
    ){

        $operation =

            new TsvToJsonOperation();

        return

            $operation->execute(

                $request

            );

    }

}