<?php

//namespace App\Modules\Text\Json\Operations\JsonToCsv\Helpers;
namespace App\Modules\Text\Json\Helpers;

class JsonToCsvHelper
{
    public function convert(array $data): string
    {
        /*
        Convert single object
        into array of objects
        */

        if ($this->isAssociative($data)) {

            $data = [$data];

        }

        /*
        Nothing to convert
        */

        if (empty($data)) {

            return '';

        }

        $rows = [];

        foreach ($data as $row) {

            $rows[] =

                JsonFlattenHelper::flattenStatic(

                    $row

                );

        }

        return $this->buildCsv($rows);
    }

   private function buildCsv(array $rows): string
{
    /*
    -------------------------
    Collect all headers
    -------------------------
    */

    $headers = [];

    foreach ($rows as $row) {

        $headers = array_merge(

            $headers,

            array_keys($row)

        );

    }

    $headers = array_unique($headers);

    sort($headers);

    /*
    -------------------------
    Open memory stream
    -------------------------
    */

    $stream = fopen(

        'php://temp',

        'r+'

    );

    /*
    Header
    */

    fputcsv(

        $stream,

        $headers

    );

    /*
    Rows
    */

    foreach ($rows as $row) {

        $line = [];

        foreach ($headers as $header) {

            $line[] =

                $row[$header]

                ??

                '';

        }

        fputcsv(

            $stream,

            $line

        );

    }

    rewind($stream);

    return stream_get_contents($stream);
}

    private function isAssociative(array $array): bool
    {
        return array_keys($array)

            !==

            range(

                0,

                count($array)-1

            );
    }
}