<?php

namespace App\Modules\Text\Json\Helpers;

class SqlToCsvHelper
{
    public function convert(
        string $sql
    ): string {

        $sql = trim($sql);

        /*
        -----------------------------------------
        Extract INSERT statement
        -----------------------------------------
        */

        if (
            !preg_match(
                '/INSERT\s+INTO\s+`?([A-Za-z0-9_]+)`?\s*\((.*?)\)\s*VALUES\s*(.*?);/is',
                $sql,
                $matches
            )
        ) {

            throw new \RuntimeException(
                'Unable to parse INSERT INTO statement.'
            );
        }

        $columnsString =
            $matches[2];

        $valuesString =
            trim($matches[3]);

        /*
        -----------------------------------------
        Columns
        -----------------------------------------
        */

        $columns =
            str_getcsv(
                $columnsString,
                ',',
                "'"
            );

        $columns =
            array_map(
                function ($column) {

                    return trim(
                        $column,
                        " \t\n\r\0\x0B`\"'"
                    );

                },
                $columns
            );

        /*
        -----------------------------------------
        Extract rows
        -----------------------------------------
        */

        $rows =
            $this->parseRows(
                $valuesString
            );

        /*
        -----------------------------------------
        Build CSV
        -----------------------------------------
        */

        $stream =
            fopen(
                'php://temp',
                'r+'
            );

        fputcsv(
            $stream,
            $columns
        );

        foreach ($rows as $row) {

            fputcsv(
                $stream,
                $row
            );
        }

        rewind($stream);

        $csv =
            stream_get_contents(
                $stream
            );

        fclose($stream);

        return $csv;
    }


    /*
    =========================================
    PARSE SQL VALUES
    =========================================
    */

    private function parseRows(
        string $values
    ): array {

        $rows = [];

        $length =
            strlen($values);

        $current = '';

        $insideString = false;

        $quote = '';

        $depth = 0;

        for (
            $i = 0;
            $i < $length;
            $i++
        ) {

            $char =
                $values[$i];

            /*
            Handle SQL string
            */

            if (
                ($char === "'" || $char === '"')
            ) {

                if (!$insideString) {

                    $insideString = true;

                    $quote = $char;

                } elseif (
                    $quote === $char
                ) {

                    /*
                    SQL escaped quote:
                    ''
                    */

                    if (
                        isset($values[$i + 1]) &&
                        $values[$i + 1] === $char
                    ) {

                        $current .=
                            $char .
                            $char;

                        $i++;

                        continue;
                    }

                    $insideString = false;
                }
            }

            if (!$insideString) {

                if ($char === '(') {

                    if ($depth > 0) {
                        $current .= $char;
                    }

                    $depth++;

                    continue;
                }

                if ($char === ')') {

                    $depth--;

                    if ($depth === 0) {

                        $rows[] =
                            $this->parseRow(
                                $current
                            );

                        $current = '';

                        continue;
                    }

                    $current .= $char;

                    continue;
                }
            }

            if ($depth > 0) {

                $current .= $char;
            }
        }

        return $rows;
    }


    /*
    =========================================
    PARSE ONE ROW
    =========================================
    */

    private function parseRow(
        string $row
    ): array {

        $values = [];

        $current = '';

        $insideString = false;

        $quote = '';

        $length =
            strlen($row);

        for (
            $i = 0;
            $i < $length;
            $i++
        ) {

            $char =
                $row[$i];

            if (
                $char === "'" ||
                $char === '"'
            ) {

                if (!$insideString) {

                    $insideString = true;

                    $quote = $char;

                } elseif (
                    $quote === $char
                ) {

                    if (
                        isset($row[$i + 1]) &&
                        $row[$i + 1] === $char
                    ) {

                        $current .=
                            $char .
                            $char;

                        $i++;

                        continue;
                    }

                    $insideString = false;
                }
            }

            if (
                $char === ',' &&
                !$insideString
            ) {

                $values[] =
                    $this->cleanValue(
                        $current
                    );

                $current = '';

                continue;
            }

            $current .= $char;
        }

        $values[] =
            $this->cleanValue(
                $current
            );

        return $values;
    }


    /*
    =========================================
    CLEAN SQL VALUE
    =========================================
    */

    private function cleanValue(
        string $value
    ): mixed {

        $value =
            trim($value);

        if (
            strtoupper($value) === 'NULL'
        ) {

            return null;
        }

        /*
        Remove SQL quotes
        */

        if (
            strlen($value) >= 2 &&
            (
                (
                    $value[0] === "'" &&
                    $value[
                        strlen($value) - 1
                    ] === "'"
                )
                ||
                (
                    $value[0] === '"' &&
                    $value[
                        strlen($value) - 1
                    ] === '"'
                )
            )
        ) {

            $value =
                substr(
                    $value,
                    1,
                    -1
                );

            /*
            Convert SQL escaped quote
            */

            $value =
                str_replace(
                    "''",
                    "'",
                    $value
                );
        }

        return $value;
    }
}