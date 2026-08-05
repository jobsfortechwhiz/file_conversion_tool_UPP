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

        $flattener = new JsonFlattener();

        $formatter = new HeaderFormatter(

            HeaderFormatter::MODE_FLATTENED

        );

        $row = $flattener->flatten(

            $json

        );

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle("Flattened");

        /*
        ----------------------------
        HEADERS
        ----------------------------
        */

        $column = 1;

        foreach (

            array_keys($row) as $path

        ) {

            $sheet->setCellValue(

                Coordinate::stringFromColumnIndex(

                    $column

                ) . "1",

                $formatter->format(

                    $path

                )

            );

            $column++;

        }

        /*
        ----------------------------
        VALUES
        ----------------------------
        */

        $column = 1;

        foreach (

            $row as $value

        ) {

            if (

                is_array($value)

            ) {

                $value = json_encode(

                    $value,

                    JSON_UNESCAPED_UNICODE

                );

            }

            $sheet->setCellValue(

                Coordinate::stringFromColumnIndex(

                    $column

                ) . "2",

                $value

            );

            $column++;

        }

        /*
        ----------------------------
        STYLE
        ----------------------------
        */

        $highestColumn =

            Coordinate::stringFromColumnIndex(

                count($row)

            );

        $sheet->getStyle(

            "A1:" . $highestColumn . "1"

        )->applyFromArray([

            "font"=>[
                "bold"=>true
            ],

            "fill"=>[
                "fillType"=>Fill::FILL_SOLID,
                "startColor"=>[
                    "rgb"=>"D9EAD3"
                ]
            ],

            "alignment"=>[
                "horizontal"=>

                    Alignment::HORIZONTAL_CENTER
            ]

        ]);

        /*
        Freeze first row
        */

        $sheet->freezePane(

            "A2"

        );

        /*
        Auto size
        */

        for (

            $i = 1;

            $i <= count($row);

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
        Save
        */

        $writer = new Xlsx(

            $spreadsheet

        );

        $writer->save(

            $outputPath

        );

        return $outputPath;

    }
}