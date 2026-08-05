<?php

namespace App\Modules\Text\Json\Common\Tabular;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReadableExcelBuilder
{

    public function build(

        array $json,

        string $outputFile

    ): void
    {

        $spreadsheet =

            new Spreadsheet();

        /*
        Remove default empty sheet
        */

        $spreadsheet->removeSheetByIndex(0);

        /*
        Extract entities
        */

        $extractor =

            new JsonEntityExtractor();

        $entities =

            $extractor->extract($json);

        /*
        Worksheet writer
        */

        $writer =

            new WorksheetWriter();

        foreach(

            $entities as

            $sheetName=>$rows

        )
        {

            if(empty($rows))
            {
                continue;
            }

            $sheet =

                $spreadsheet->createSheet();

            $sheet->setTitle(

                substr(

                    preg_replace(

                        '/[\\\\\\/\\?\\*\\[\\]:]/',

                        '',

                        $sheetName

                    ),

                    0,

                    31

                )

            );

            $writer->write(

                $sheet,

                $rows

            );

        }

        /*
        Make first worksheet active
        */

        if(

            $spreadsheet

            ->getSheetCount()

            >0

        )
        {

            $spreadsheet

            ->setActiveSheetIndex(0);

        }

        $xlsx =

            new Xlsx(

                $spreadsheet

            );

        $xlsx->save(

            $outputFile

        );

    }

}