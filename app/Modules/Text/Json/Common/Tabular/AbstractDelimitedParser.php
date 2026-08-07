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
        $stream = fopen($file, "r");

        if ($stream === false) {
            return [];
        }

        $rows = $this->parseStream($stream);

        fclose($stream);

        return $rows;
    }

    public function parseContent(
        string $content
    ): array
    {
        if (trim($content) === '') {
            return [];
        }

        $stream = fopen(
            "php://temp",
            "r+"
        );

        if ($stream === false) {
            return [];
        }

        fwrite(
            $stream,
            $content
        );

        rewind($stream);

        $rows = $this->parseStream($stream);

        fclose($stream);

        return $rows;
    }

    protected function parseStream(
        $stream
    ): array
    {
        $headers = fgetcsv(
            $stream,
            0,
            $this->delimiter()
        );

        if ($headers === false) {
            return [];
        }

        $headers = array_map(
            'trim',
            $headers
        );

        $rows = [];

        while (
            ($values = fgetcsv(
                $stream,
                0,
                $this->delimiter()
            )) !== false
        ) {

            /*
             * Ignore completely empty rows.
             */
            if (
                count($values) === 1
                &&
                trim((string)$values[0]) === ''
            ) {
                continue;
            }

            $row = [];

            foreach (
                $headers as $index => $header
            ) {

                $value =
                    $values[$index]
                    ??
                    '';

                $row[$header] =
                    $this->castValue($value);
            }

            $rows[] = $row;
        }

        return $rows;
    }

    protected function castValue(
        mixed $value
    ): mixed
    {
        if ($value === null) {
            return '';
        }

        $value = trim(
            (string)$value
        );

        if ($value === '') {
            return '';
        }

        /*
         * Restore JSON arrays/objects
         * stored inside a CSV/TSV cell.
         */
        if (
            str_starts_with($value, '[')
            ||
            str_starts_with($value, '{')
        ) {

            $decoded = json_decode(
                $value,
                true
            );

            if (
                json_last_error()
                ===
                JSON_ERROR_NONE
            ) {
                return $decoded;
            }
        }

        if (
            strcasecmp(
                $value,
                'true'
            ) === 0
        ) {
            return true;
        }

        if (
            strcasecmp(
                $value,
                'false'
            ) === 0
        ) {
            return false;
        }

        if (
            strcasecmp(
                $value,
                'null'
            ) === 0
        ) {
            return null;
        }

        if (is_numeric($value)) {

            return str_contains(
                $value,
                '.'
            )
                ? (float)$value
                : (int)$value;
        }

        return $value;
    }
}