<?php

namespace App\Modules\Text\Json\Helpers;

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ExcelToJsonHelper
{
    /**
     * Convert Excel workbook to JSON.
     *
     * Supports:
     *
     * 1. Single worksheet
     * 2. Multiple worksheets
     * 3. XLSX
     * 4. XLS
     * 5. CSV
     *
     * For multiple worksheets:
     *
     * Location       -> location
     * Organizations  -> organizations
     * Employees      -> employees
     *
     * If a sheet has multiple rows,
     * it becomes an array of objects.
     *
     * If a sheet has exactly one row,
     * it becomes an object.
     */
    public function convert(
        string $filePath
    ): string {

        /*
        ============================================
        LOAD WORKBOOK
        ============================================
        */

        $spreadsheet =
            IOFactory::load(
                $filePath
            );


        /*
        ============================================
        GET ALL WORKSHEETS
        ============================================
        */

        $sheets =
            $spreadsheet->getAllSheets();


        /*
        ============================================
        NO SHEETS
        ============================================
        */

        if (empty($sheets)) {

            return "{}";
        }


        /*
        ============================================
        SINGLE SHEET
        ============================================
        */

        if (count($sheets) === 1) {

            $sheet =
                $sheets[0];

            $rows =
                $this->readSheet(
                    $sheet
                );


            /*
             * Empty worksheet
             */

            if (empty($rows)) {

                return "[]";
            }


            /*
             * A normal Excel file is converted
             * into an array of records.
             */

            return json_encode(
                $rows,
                JSON_PRETTY_PRINT |
                JSON_UNESCAPED_UNICODE |
                JSON_UNESCAPED_SLASHES
            );
        }


        /*
        ============================================
        MULTIPLE SHEETS
        ============================================
        */

        $result = [];


        foreach ($sheets as $sheet) {

            $sheetName =
                $sheet->getTitle();

            $rows =
                $this->readSheet(
                    $sheet
                );


            /*
             * Ignore empty worksheets.
             */

            if (empty($rows)) {
                continue;
            }


            /*
             * Convert worksheet name to
             * JSON property.
             *
             * "Organizations"
             *       ↓
             * "organizations"
             */

            $key =
                $this->toJsonKey(
                    $sheetName
                );


            /*
             * ------------------------------------
             * ONE RECORD
             * ------------------------------------
             *
             * Location:
             *
             * [
             *   {
             *      country: "India",
             *      state: "..."
             *   }
             * ]
             *
             * becomes:
             *
             * "location": {
             *      ...
             * }
             */

            if (count($rows) === 1) {

                $result[$key] =
                    $rows[0];

                continue;
            }


            /*
             * ------------------------------------
             * MULTIPLE RECORDS
             * ------------------------------------
             *
             * Organizations:
             *
             * [
             *   {...},
             *   {...}
             * ]
             *
             * remains an array.
             */

            $result[$key] =
                $rows;
        }


        /*
        ============================================
        RETURN JSON
        ============================================
        */

        return json_encode(
            $result,
            JSON_PRETTY_PRINT |
            JSON_UNESCAPED_UNICODE |
            JSON_UNESCAPED_SLASHES
        );
    }


    /**
     * Read one worksheet.
     *
     * First non-empty row = headers.
     * Remaining rows = records.
     */
    private function readSheet(
        Worksheet $sheet
    ): array {

        $rows =
            $sheet->toArray(
                null,
                true,
                true,
                false
            );


        /*
        ============================================
        REMOVE COMPLETELY EMPTY ROWS
        ============================================
        */

        $rows =
            array_values(
                array_filter(
                    $rows,
                    function ($row) {

                        foreach ($row as $value) {

                            if (
                                $value !== null &&
                                trim((string) $value) !== ''
                            ) {

                                return true;
                            }
                        }

                        return false;
                    }
                )
            );


        /*
        ============================================
        NO DATA
        ============================================
        */

        if (empty($rows)) {
            return [];
        }


        /*
        ============================================
        FIRST ROW = HEADERS
        ============================================
        */

        $headers =
            array_shift(
                $rows
            );


        /*
        Normalize headers.
        */

        $headers =
            array_map(
                function ($header, $index) {

                    $header =
                        trim(
                            (string) $header
                        );


                    /*
                     * Empty header fallback.
                     */

                    if ($header === '') {

                        return 'column_' .
                            ($index + 1);
                    }

                    return $header;

                },
                $headers,
                array_keys($headers)
            );


        /*
        ============================================
        BUILD RECORDS
        ============================================
        */

        $result = [];


        foreach ($rows as $row) {

            /*
             * Ignore completely empty row.
             */

            if (
                $this->isEmptyRow($row)
            ) {

                continue;
            }


            $item = [];


            foreach (
                $headers as $index => $header
            ) {

                $value =
                    $row[$index] ?? null;


                /*
                 * Convert empty Excel cells
                 * to null.
                 */

                if (
                    $value === ''
                ) {

                    $value = null;
                }


                /*
                 * Try to convert JSON-looking
                 * arrays/objects back into arrays.
                 *
                 * Example:
                 *
                 * ["Python","JavaScript","SQL"]
                 *
                 * becomes:
                 *
                 * [
                 *   "Python",
                 *   "JavaScript",
                 *   "SQL"
                 * ]
                 */

                if (
                    is_string($value)
                ) {

                    $decoded =
                        $this->decodeJsonValue(
                            $value
                        );

                    if (
                        $decoded['valid']
                    ) {

                        $value =
                            $decoded['value'];
                    }
                }


                $item[
                    $this->toJsonKey(
                        $header
                    )
                ] = $value;
            }


            /*
             * Remove trailing null fields.
             */

            $item =
                $this->removeTrailingNulls(
                    $item
                );


            if (!empty($item)) {

                $result[] =
                    $item;
            }
        }


        return $result;
    }


    /**
     * Check whether an Excel row is empty.
     */
    private function isEmptyRow(
        array $row
    ): bool {

        foreach ($row as $value) {

            if (
                $value !== null &&
                trim((string) $value) !== ''
            ) {

                return false;
            }
        }

        return true;
    }


    /**
     * Convert a worksheet/header name
     * into a JSON-style key.
     *
     * Examples:
     *
     * "Created At"
     *     -> "created_at"
     *
     * "Organizations"
     *     -> "organizations"
     *
     * "created_at"
     *     -> "created_at"
     */
    private function toJsonKey(
        string $value
    ): string {

        $value =
            trim($value);


        /*
         * Replace spaces and hyphens.
         */

        $value =
            preg_replace(
                '/[\s\-]+/',
                '_',
                $value
            );


        /*
         * Remove unsupported characters.
         */

        $value =
            preg_replace(
                '/[^A-Za-z0-9_]/',
                '',
                $value
            );


        /*
         * Lowercase.
         */

        return strtolower(
            $value
        );
    }


    /**
     * Decode a cell if it contains
     * JSON data.
     *
     * Example:
     *
     * ["Python","JavaScript"]
     *
     * becomes an actual PHP array.
     */
    private function decodeJsonValue(
        string $value
    ): array {

        $value =
            trim($value);


        /*
         * Only attempt JSON decoding
         * when it looks like JSON.
         */

        if (
            !str_starts_with($value, '[') &&
            !str_starts_with($value, '{')
        ) {

            return [
                'valid' => false,
                'value' => $value
            ];
        }


        $decoded =
            json_decode(
                $value,
                true
            );


        if (
            json_last_error() !== JSON_ERROR_NONE
        ) {

            return [
                'valid' => false,
                'value' => $value
            ];
        }


        return [
            'valid' => true,
            'value' => $decoded
        ];
    }


    /**
     * Remove trailing null values.
     */
    private function removeTrailingNulls(
        array $item
    ): array {

        while (
            !empty($item)
        ) {

            $lastKey =
                array_key_last(
                    $item
                );

            if (
                $item[$lastKey] !== null
            ) {

                break;
            }

            unset(
                $item[$lastKey]
            );
        }

        return $item;
    }
}

