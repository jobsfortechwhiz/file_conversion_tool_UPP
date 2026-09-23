<?php

namespace App\Modules\Text\Json\Common\Tabular;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class WorksheetWriter
{
    public function write(
        Worksheet $sheet,
        array $rows
    ): void {

        if (empty($rows)) {
            return;
        }


        /*
        ============================================
        FIND ALL COLUMNS
        ============================================
        */

        $headers = [];

        foreach ($rows as $row) {

            if (!is_array($row)) {
                continue;
            }

            foreach (
                array_keys($row)
                as $header
            ) {

                if (
                    !in_array(
                        $header,
                        $headers,
                        true
                    )
                ) {

                    $headers[] =
                        $header;
                }
            }
        }


        if (empty($headers)) {
            return;
        }


        /*
        ============================================
        WRITE HEADER
        ============================================
        */

        foreach (
            $headers as $index => $header
        ) {

            $column =
                Coordinate::stringFromColumnIndex(
                    $index + 1
                );

            $sheet->setCellValue(
                $column . '1',
                $this->formatHeader(
                    $header
                )
            );
        }


        /*
        ============================================
        WRITE ROWS
        ============================================
        */

        $excelRow = 2;

        foreach ($rows as $row) {

            foreach (
                $headers as $index => $header
            ) {

                $column =
                    Coordinate::stringFromColumnIndex(
                        $index + 1
                    );

                $value =
                    $row[$header] ?? '';


                /*
                 * Arrays become JSON text.
                 */

                if (is_array($value)) {

                    $value =
                        json_encode(
                            $value,
                            JSON_UNESCAPED_UNICODE |
                            JSON_UNESCAPED_SLASHES
                        );
                }


                /*
                 * Boolean.
                 */

                elseif (is_bool($value)) {

                    $value =
                        $value
                        ? 'true'
                        : 'false';
                }


                /*
                 * Null.
                 */

                elseif ($value === null) {

                    $value = '';
                }


                /*
                 * Write cell.
                 */

                $sheet->setCellValue(
                    $column . $excelRow,
                    $value
                );
            }

            $excelRow++;
        }


        /*
        ============================================
        HEADER STYLE
        ============================================
        */

        $lastColumn =
            Coordinate::stringFromColumnIndex(
                count($headers)
            );

        $sheet
            ->getStyle(
                'A1:' .
                $lastColumn .
                '1'
            )
            ->applyFromArray([

                'font' => [
                    'bold' => true
                ],

                'fill' => [
                    'fillType' =>
                        Fill::FILL_SOLID,

                    'startColor' => [
                        'rgb' => 'D9EAD3'
                    ]
                ],

                'alignment' => [

                    'horizontal' =>
                        Alignment::HORIZONTAL_CENTER,

                    'vertical' =>
                        Alignment::VERTICAL_CENTER,

                    'wrapText' => true
                ]
            ]);


        /*
        ============================================
        FREEZE HEADER
        ============================================
        */

        $sheet->freezePane(
            'A2'
        );


        /*
        ============================================
        AUTO FILTER
        ============================================
        */

        $sheet->setAutoFilter(
            'A1:' .
            $lastColumn .
            ($excelRow - 1)
        );


        /*
        ============================================
        AUTO SIZE
        ============================================
        */

        for (
            $i = 1;
            $i <= count($headers);
            $i++
        ) {

            $sheet
                ->getColumnDimension(
                    Coordinate::stringFromColumnIndex(
                        $i
                    )
                )
                ->setAutoSize(true);
        }
    }


    /**
     * Convert:
     *
     * created_at
     *
     * into:
     *
     * Created At
     */
    private function formatHeader(
        string $header
    ): string {

        return ucwords(
            str_replace(
                '_',
                ' ',
                $header
            )
        );
    }
}

