<?php

namespace App\Modules\Text\Json\Common\Tabular;

use App\Modules\Text\Json\Common\Reverse\TableParserInterface;

class HtmlParser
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

        $html = file_get_contents($file);

        if (
            $html === false ||
            trim($html) === ''
        ) {
            return [];
        }

        libxml_use_internal_errors(true);

        $dom = new \DOMDocument();

        $loaded = $dom->loadHTML(
            '<?xml encoding="UTF-8">' . $html
        );

        libxml_clear_errors();

        if (!$loaded) {
            return [];
        }

        $tables =
            $dom->getElementsByTagName('table');

        if ($tables->length === 0) {
            return [];
        }

        $table =
            $tables->item(0);

        $rows =
            $table->getElementsByTagName('tr');

        if ($rows->length < 2) {
            return [];
        }

        /*
        -------------------------
        Headers
        -------------------------
        */

        $headers = [];

        $headerRow =
            $rows->item(0);

        $headerCells =
            $headerRow->getElementsByTagName('th');

        foreach ($headerCells as $cell) {

            $headers[] =
                trim($cell->textContent);

        }

        /*
        If the first <tr> doesn't contain <th>,
        find the first row containing <th>.
        */

        if (empty($headers)) {

            foreach ($rows as $row) {

                $cells =
                    $row->getElementsByTagName('th');

                if ($cells->length === 0) {
                    continue;
                }

                foreach ($cells as $cell) {

                    $headers[] =
                        trim($cell->textContent);

                }

                break;
            }
        }

        if (empty($headers)) {
            return [];
        }

        /*
        -------------------------
        Data rows
        -------------------------
        */

        $result = [];

        foreach ($rows as $row) {

            $cells =
                $row->getElementsByTagName('td');

            if ($cells->length === 0) {
                continue;
            }

            $item = [];

            foreach (
                $headers as $index => $header
            ) {

                $cell =
                    $cells->item($index);

                $value =
                    $cell !== null
                    ? trim($cell->textContent)
                    : '';

                $item[$header] =
                    $this->castValue($value);
            }

            /*
            Don't add completely empty rows.
            */

            if (!empty($item)) {

                $hasValue = false;

                foreach ($item as $value) {

                    if (
                        $value !== '' &&
                        $value !== null
                    ) {
                        $hasValue = true;
                        break;
                    }
                }

                if ($hasValue) {
                    $result[] = $item;
                }
            }
        }

        return $result;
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
                'html_'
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
            strcasecmp($value, 'true') === 0
        ) {
            return true;
        }

        if (
            strcasecmp($value, 'false') === 0
        ) {
            return false;
        }

        if (
            strcasecmp($value, 'null') === 0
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