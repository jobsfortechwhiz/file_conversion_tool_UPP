<?php

namespace App\Modules\Text\Json\Common\Tabular;

use App\Modules\Text\Json\Common\Reverse\TableParserInterface;

class MarkdownParser
    extends AbstractStructuredParser
    implements TableParserInterface
{
    protected function extractRows(
        string $file
    ): array
    {
        if (!is_file($file)) {
            return [];
        }

        $markdown =
            file_get_contents($file);

        if (
            $markdown === false ||
            trim($markdown) === ''
        ) {
            return [];
        }

        $lines =
            preg_split(
                "/\r\n|\n|\r/",
                $markdown
            );

        $headers = [];

        $result = [];

        $headerFound = false;

        $separatorFound = false;

        foreach ($lines as $line) {

            $line = trim($line);

            if ($line === '') {
                continue;
            }

            /*
            Ignore Markdown headings
            */

            if (
                str_starts_with(
                    $line,
                    '#'
                )
            ) {
                continue;
            }

            /*
            Only process table rows
            */

            if (
                !str_starts_with(
                    $line,
                    '|'
                )
            ) {
                continue;
            }

            $cells =
                $this->splitRow($line);

            if (empty($cells)) {
                continue;
            }

            /*
            First table row = headers
            */

            if (!$headerFound) {

                $headers = $cells;

                $headerFound = true;

                continue;
            }

            /*
            Second table row = Markdown separator
            */

            if (!$separatorFound) {

                if (
                    $this->isSeparatorRow(
                        $cells
                    )
                ) {

                    $separatorFound = true;

                    continue;
                }

                $separatorFound = true;
            }

            /*
            Data row
            */

            $row = [];

            foreach (
                $headers as $index => $header
            ) {

                $value =
                    $cells[$index]
                    ??
                    '';

                $row[$header] =
                    $this->castValue(
                        $value
                    );
            }

            /*
            Skip completely empty rows
            */

            $hasValue = false;

            foreach ($row as $value) {

                if (
                    $value !== '' &&
                    $value !== null
                ) {
                    $hasValue = true;
                    break;
                }
            }

            if ($hasValue) {
                $result[] = $row;
            }
        }

        return $result;
    }

    private function splitRow(
        string $line
    ): array
    {
        /*
        Remove outer | characters.
        */

        $line =
            trim(
                $line,
                " \t|"
            );

        if ($line === '') {
            return [];
        }

        /*
        Split on | that is NOT escaped.
        */

        $cells =
            preg_split(
                '/(?<!\\\\)\|/',
                $line
            );

        $result = [];

        foreach ($cells as $cell) {

            $cell =
                trim($cell);

            /*
            Restore escaped pipes.
            */

            $cell =
                str_replace(
                    '\\|',
                    '|',
                    $cell
                );

            $result[] =
                $cell;
        }

        return $result;
    }

    private function isSeparatorRow(
        array $cells
    ): bool
    {
        if (empty($cells)) {
            return false;
        }

        foreach ($cells as $cell) {

            $cell =
                trim($cell);

            if (
                !preg_match(
                    '/^:?-{3,}:?$/',
                    $cell
                )
            ) {
                return false;
            }
        }

        return true;
    }

    public function parseContent(
        string $content
    ): array
    {
        if (trim($content) === '') {
            return [];
        }

        $tmp =
            tempnam(
                sys_get_temp_dir(),
                'md_'
            );

        file_put_contents(
            $tmp,
            $content
        );

        /*
        IMPORTANT:
        Do NOT call $this->parse().
        Directly call extractRows().
        */

        try {

            return $this->extractRows($tmp);

        } finally {

            if (is_file($tmp)) {
                unlink($tmp);
            }
        }
    }

    private function castValue(
        string $value
    ): mixed
    {
        $value = trim($value);

        if ($value === '') {
            return '';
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

        if (
            str_starts_with($value, '[') ||
            str_starts_with($value, '{')
        ) {

            $decoded =
                json_decode(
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

        return $value;
    }
}