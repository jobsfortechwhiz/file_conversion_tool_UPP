<?php

namespace App\Modules\Text\Json\Common\Tabular;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReadableExcelBuilder
{
    public function build(
        array $json,
        string $outputFile
    ): void {

        /*
        ============================================
        CREATE WORKBOOK
        ============================================
        */

        $spreadsheet =
            new Spreadsheet();


        /*
        Remove default worksheet.
        */

        $spreadsheet
            ->removeSheetByIndex(0);


        /*
        ============================================
        EXTRACT ENTITIES
        ============================================
        */

        $extractor =
            new JsonEntityExtractor();

        $entities =
            $extractor->extract($json);


        /*
        ============================================
        DEBUG
        ============================================
        */

        log_message(
            'debug',
            'Readable entities: ' .
            implode(
                ', ',
                array_keys($entities)
            )
        );


        /*
        ============================================
        WRITE EACH ENTITY AS A SHEET
        ============================================
        */

        $writer =
            new WorksheetWriter();

        $usedSheetNames = [];


        foreach (
            $entities as $entityName => $rows
        ) {

            /*
             * Skip entities with no rows.
             */

            if (
                empty($rows)
            ) {
                continue;
            }


            /*
             * Create valid Excel sheet name.
             */

            $sheetName =
                preg_replace(
                    '/[\\\\\/\?\*\[\]:]/',
                    '',
                    $entityName
                );

            if (
                $sheetName === ''
            ) {

                $sheetName =
                    'Sheet';
            }


            /*
             * Excel worksheet names:
             *
             * maximum 31 characters.
             */

            $sheetName =
                substr(
                    $sheetName,
                    0,
                    31
                );


            /*
             * Make name unique.
             */

            $originalName =
                $sheetName;

            $counter = 1;

            while (
                in_array(
                    $sheetName,
                    $usedSheetNames,
                    true
                )
            ) {

                $suffix =
                    '_' .
                    $counter;

                $sheetName =
                    substr(
                        $originalName,
                        0,
                        31 -
                        strlen($suffix)
                    ) .
                    $suffix;

                $counter++;
            }

            $usedSheetNames[] =
                $sheetName;


            /*
             * ====================================
             * CREATE SHEET
             * ====================================
             */

            $sheet =
                $spreadsheet->createSheet();

            $sheet->setTitle(
                $sheetName
            );


            /*
             * ====================================
             * WRITE TABLE
             * ====================================
             */

            $writer->write(
                $sheet,
                $rows
            );
        }


        /*
        ============================================
        NO DATA
        ============================================
        */

        if (
            $spreadsheet->getSheetCount() === 0
        ) {

            $sheet =
                $spreadsheet->createSheet();

            $sheet->setTitle(
                'Readable'
            );

            $sheet->setCellValue(
                'A1',
                'No readable data found.'
            );
        }


        /*
        ============================================
        FIRST SHEET ACTIVE
        ============================================
        */

        $spreadsheet
            ->setActiveSheetIndex(0);


        /*
        ============================================
        SAVE
        ============================================
        */

        $xlsx =
            new Xlsx(
                $spreadsheet
            );

        $xlsx->save(
            $outputFile
        );
    }
}

