<?php

namespace App\Modules\Text\Json\Common\Tabular;

class TsvWriter
extends AbstractTableWriter
{

    protected function beginDocument(

        $stream,

        string $title,

        array $headers

    ): void
    {

        fwrite(

            $stream,

            implode(

                "\t",

                $headers

            )

            . PHP_EOL

        );

    }

    protected function writeRow(

        $stream,

        array $row

    ): void
    {

        foreach ($row as &$value) {

            if (

                is_string($value)

            ) {

                $value = str_replace(

                    [

                        "\t",

                        "\r",

                        "\n"

                    ],

                    " ",

                    $value

                );

            }

        }

        fwrite(

            $stream,

            implode(

                "\t",

                $row

            )

            . PHP_EOL

        );

    }

    protected function endDocument(

        $stream

    ): void
    {

    }

}