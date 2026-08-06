<?php

namespace App\Modules\Text\Json\Common\Tabular;

class CsvWriter extends AbstractTableWriter
{

    protected function beginDocument(

        $stream,

        string $title,

        array $headers

    ): void
    {

        fputcsv(

            $stream,

            $headers

        );

    }

    protected function writeRow(

        $stream,

        array $row

    ): void
    {

        fputcsv(

            $stream,

            $row

        );

    }

    protected function endDocument(

        $stream

    ): void
    {

        /*
        Nothing required for CSV
        */

    }

}