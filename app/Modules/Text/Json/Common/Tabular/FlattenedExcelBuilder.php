<?php

namespace App\Modules\Text\Json\Common\Tabular;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class FlattenedExcelBuilder
{
    public function build(
        array $json,
        string $outputPath
    ): string {

        /*
        ============================================
        FLATTEN JSON
        ============================================
        */

        $flattener =
            new JsonFlattener();

        /*
        IMPORTANT:
        flatten() now returns multiple rows.

        Example:

        [
            [
                "location.country" => "India",
                "organizations.name" => "GeeksforGeeks",
                "organizations.type" => "Educational"
            ],
            [
                "location.country" => "India",
                "organizations.name" => "TechCorp",
                "organizations.type" => "Technology"
            ]
        ]
        */

        $rows =
            $flattener->flatten($json);


        /*
        ============================================
        CREATE SPREADSHEET
        ============================================
        */

        $spreadsheet =
            new Spreadsheet();

        $sheet =
            $spreadsheet->getActiveSheet();

        $sheet->setTitle(
            "Flattened"
        );


        /*
        ============================================
        NO DATA
        ============================================
        */

        if (empty($rows)) {

            $sheet->setCellValue(
                "A1",
                "No data"
            );

            $writer =
                new Xlsx($spreadsheet);

            $writer->save(
                $outputPath
            );

            return $outputPath;
        }


        /*
        ============================================
        COLLECT ALL HEADERS
        ============================================
        */

        $headers = [];

        foreach ($rows as $row) {

            if (!is_array($row)) {
                continue;
            }

            foreach (
                array_keys($row)
                as $path
            ) {

                if (
                    !in_array(
                        $path,
                        $headers,
                        true
                    )
                ) {

                    $headers[] = $path;
                }
            }
        }


        /*
        ============================================
        HEADER FORMATTER
        ============================================
        */

        $formatter =
            new HeaderFormatter(
                HeaderFormatter::MODE_FLATTENED
            );


        /*
        ============================================
        WRITE HEADERS
        ============================================
        */

        $column = 1;

        foreach ($headers as $path) {

            $cell =
                Coordinate::stringFromColumnIndex(
                    $column
                ) . "1";

            $sheet->setCellValue(
                $cell,
                $formatter->format($path)
            );

            $column++;
        }


        /*
        ============================================
        WRITE DATA ROWS
        ============================================
        */

        $excelRow = 2;

        foreach ($rows as $row) {

            $column = 1;

            foreach ($headers as $header) {

                $value =
                    $row[$header] ?? "";

                /*
                Arrays become JSON text.
                */

                if (
                    is_array($value) ||
                    is_object($value)
                ) {

                    $value =
                        json_encode(
                            $value,
                            JSON_UNESCAPED_UNICODE |
                            JSON_UNESCAPED_SLASHES
                        );
                }

                elseif (is_bool($value)) {

                    $value =
                        $value
                        ? "true"
                        : "false";
                }

                elseif ($value === null) {

                    $value = "";
                }

                $cell =
                    Coordinate::stringFromColumnIndex(
                        $column
                    ) .
                    $excelRow;

                $sheet->setCellValue(
                    $cell,
                    $value
                );

                $column++;
            }

            $excelRow++;
        }


        /*
        ============================================
        STYLE HEADER
        ============================================
        */

        $highestColumn =
            Coordinate::stringFromColumnIndex(
                count($headers)
            );

        $sheet
            ->getStyle(
                "A1:" .
                $highestColumn .
                "1"
            )
            ->applyFromArray([

                "font" => [
                    "bold" => true
                ],

                "fill" => [
                    "fillType" =>
                        Fill::FILL_SOLID,

                    "startColor" => [
                        "rgb" => "D9EAD3"
                    ]
                ],

                "alignment" => [
                    "horizontal" =>
                        Alignment::HORIZONTAL_CENTER,

                    "vertical" =>
                        Alignment::VERTICAL_CENTER,

                    "wrapText" => true
                ]
            ]);


        /*
        ============================================
        FREEZE HEADER
        ============================================
        */

        $sheet->freezePane(
            "A2"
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


        /*
        ============================================
        FILTER
        ============================================
        */

        $sheet->setAutoFilter(
            "A1:" .
            $highestColumn .
            ($excelRow - 1)
        );


        /*
        ============================================
        SAVE
        ============================================
        */

        $writer =
            new Xlsx(
                $spreadsheet
            );

        $writer->save(
            $outputPath
        );

        return $outputPath;
    }
}

