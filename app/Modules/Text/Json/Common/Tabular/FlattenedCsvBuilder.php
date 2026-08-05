<?php

namespace App\Modules\Text\Json\Common\Tabular;

//use App\Modules\Text\Json\Common\JsonFlattener;
use App\Modules\Text\Json\Common\Tabular\JsonFlattener;

class FlattenedCsvBuilder
{

    public function build(

        array $json,

        string $csvFile

    ): void
    {

        $flattener =

            new JsonFlattener();

        $flat =

            $flattener->flatten(

                $json

            );

        $headers =

            array_keys(

                $flat

            );

        $writer =

            fopen(

                $csvFile,

                "w"

            );

        /*
        Header row
        */

        fputcsv(

            $writer,

            $headers

        );

        /*
        Single data row
        */

        fputcsv(

            $writer,

            array_values(

                $flat

            )

        );

        fclose(

            $writer

        );

    }

}