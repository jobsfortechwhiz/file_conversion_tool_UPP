<?php

namespace App\Modules\Text\Json\Helpers;

class CsvToSqlHelper
{
    public function convert(
        string $csv,
        string $tableName = 'data'
    ): string {

        $csv = trim($csv);

        if ($csv === '') {
            return '';
        }

        /*
        -----------------------------------------
        Parse CSV
        -----------------------------------------
        */

        $stream = fopen(
            'php://temp',
            'r+'
        );

        fwrite(
            $stream,
            $csv
        );

        rewind($stream);

        $headers = fgetcsv($stream);

        if (!$headers) {

            fclose($stream);

            return '';
        }

        /*
        -----------------------------------------
        Clean headers
        -----------------------------------------
        */

        $headers = array_map(
            function ($header) {

                $header =
                    trim((string) $header);

                $header =
                    preg_replace(
                        '/[^A-Za-z0-9_]/',
                        '_',
                        $header
                    );

                if ($header === '') {
                    $header = 'column';
                }

                return $header;

            },
            $headers
        );

        /*
        -----------------------------------------
        Read rows
        -----------------------------------------
        */

        $rows = [];

        while (($row = fgetcsv($stream)) !== false) {

            if (
                count(
                    array_filter(
                        $row,
                        fn($value) =>
                            $value !== null &&
                            trim((string) $value) !== ''
                    )
                ) === 0
            ) {
                continue;
            }

            $rows[] = $row;
        }

        fclose($stream);

        if (empty($rows)) {
            return '';
        }

        /*
        -----------------------------------------
        Detect column types
        -----------------------------------------
        */

        $types = [];

        foreach ($headers as $index => $header) {

            $values = [];

            foreach ($rows as $row) {

                $values[] =
                    $row[$index] ?? '';
            }

            $types[$header] =
                $this->detectType($values);
        }

        /*
        -----------------------------------------
        Table name
        -----------------------------------------
        */

        $tableName =
            preg_replace(
                '/[^A-Za-z0-9_]/',
                '_',
                $tableName
            );

        if (!$tableName) {
            $tableName = 'data';
        }

        /*
        -----------------------------------------
        CREATE TABLE
        -----------------------------------------
        */

        $sql = '';

        $sql .=
            "CREATE TABLE `{$tableName}` (\n";

        $definitions = [];

        foreach ($headers as $header) {

            $definitions[] =
                "    `" .
                $header .
                "` " .
                $types[$header];
        }

        $sql .=
            implode(
                ",\n",
                $definitions
            );

        $sql .=
            "\n);\n\n";

        /*
        -----------------------------------------
        INSERT statements
        -----------------------------------------
        */

        $sql .=
            "INSERT INTO `" .
            $tableName .
            "` (`" .
            implode(
                "`, `",
                $headers
            ) .
            "`)\nVALUES\n";

        $insertRows = [];

        foreach ($rows as $row) {

            $values = [];

            foreach ($headers as $index => $header) {

                $value =
                    $row[$index] ?? null;

                $values[] =
                    $this->sqlValue(
                        $value,
                        $types[$header]
                    );
            }

            $insertRows[] =
                "(" .
                implode(
                    ", ",
                    $values
                ) .
                ")";
        }

        $sql .=
            implode(
                ",\n",
                $insertRows
            );

        $sql .= ";\n";

        return $sql;
    }


    /*
    =========================================
    DETECT SQL TYPE
    =========================================
    */

    private function detectType(
        array $values
    ): string {

        $hasDecimal = false;
        $hasInteger = true;

        foreach ($values as $value) {

            $value =
                trim((string) $value);

            if ($value === '') {
                continue;
            }

            /*
            Boolean
            */

            if (
                strtolower($value) === 'true' ||
                strtolower($value) === 'false'
            ) {
                continue;
            }

            /*
            Integer
            */

            if (
                filter_var(
                    $value,
                    FILTER_VALIDATE_INT
                ) !== false
            ) {
                continue;
            }

            $hasInteger = false;

            /*
            Decimal
            */

            if (
                is_numeric($value)
            ) {

                $hasDecimal = true;

                continue;
            }

            /*
            Anything else = TEXT
            */

            return 'TEXT';
        }

        if ($hasInteger) {
            return 'INT';
        }

        if ($hasDecimal) {
            return 'DECIMAL(20,6)';
        }

        return 'TEXT';
    }


    /*
    =========================================
    CONVERT VALUE TO SQL
    =========================================
    */

    private function sqlValue(
        mixed $value,
        string $type
    ): string {

        if (
            $value === null ||
            trim((string) $value) === ''
        ) {
            return 'NULL';
        }

        $value =
            trim((string) $value);

        /*
        Boolean
        */

        if ($type === 'BOOLEAN') {

            return
                strtolower($value) === 'true'
                ? 'TRUE'
                : 'FALSE';
        }

        /*
        Numeric
        */

        if (
            $type === 'INT' ||
            str_starts_with(
                $type,
                'DECIMAL'
            )
        ) {

            return
                is_numeric($value)
                ? $value
                : 'NULL';
        }

        /*
        String
        */

        return "'" .
            str_replace(
                "'",
                "''",
                $value
            ) .
            "'";
    }
}