<?php

namespace App\Modules\Text\Json\Common\Tabular;

class CsvWriter
{

    public function write(

        string $file,

        array $rows

    ): void
    {

        $fp = fopen($file, "w");

        if(empty($rows))
        {
            fclose($fp);
            return;
        }

        /*
        headers
        */

        fputcsv(

            $fp,

            array_keys(

                $rows[0]

            )

        );

        foreach(

            $rows as

            $row

        ){

            fputcsv(

                $fp,

                $row

            );

        }

        fclose($fp);

    }

}