<?php

namespace App\Modules\Text\Json\Common\Tabular;

abstract class AbstractDelimitedParser
    extends AbstractTableParser
{

    abstract protected function delimiter(): string;

    protected function parseFile(
        string $file
    ): array
    {

        $stream = fopen(

            $file,

            "r"

        );

        if (!$stream) {

            return [];

        }

        $headerLine = fgets($stream);

        if ($headerLine === false) {

            fclose($stream);

            return [];

        }

        $headers = explode(

            $this->delimiter(),

            trim($headerLine)

        );

        $rows = [];

        while (($line = fgets($stream)) !== false) {

            $line = trim($line);

            if ($line === "") {

                continue;

            }

            $columns = explode(

                $this->delimiter(),

                $line

            );

            $row = [];

            foreach (

                $headers as

                $index => $header

            ) {

                $value =

                    $columns[$index]

                    ??

                    "";

                /*
                Restore JSON arrays
                */

                $decoded = json_decode(

                    $value,

                    true

                );

                if (

                    json_last_error()

                    ===

                    JSON_ERROR_NONE

                    &&

                    is_array($decoded)

                ) {

                    $value = $decoded;

                }

                $row[$header] =

                    $value;

            }

            $rows[] = $row;

        }

        fclose($stream);

        return $rows;

    }

}