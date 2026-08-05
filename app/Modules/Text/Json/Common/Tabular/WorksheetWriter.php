<?php

namespace App\Modules\Text\Json\Common\Tabular;

use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class WorksheetWriter
{

    public function write(

        Worksheet $sheet,

        array $rows

    ): void
    {

        if(empty($rows))
        {
            return;
        }

        /*
        ----------------------------
        Build Header List
        ----------------------------
        */

        $headers=[];

        foreach($rows as $row)
        {
            foreach($row as $key=>$value)
            {
                $headers[$key]=$key;
            }
        }

        $headers=array_values($headers);

        /*
        ----------------------------
        Write Header
        ----------------------------
        */

        foreach($headers as $index=>$header)
        {

            $column=

                Coordinate::stringFromColumnIndex(

                    $index+1

                );

            $sheet->setCellValue(

                $column."1",

                ucwords(

                    str_replace(

                        "_",

                        " ",

                        $header

                    )

                )

            );

        }

        /*
        ----------------------------
        Header Style
        ----------------------------
        */

        $highestColumn=

            Coordinate::stringFromColumnIndex(

                count($headers)

            );

        $sheet->getStyle(

            "A1:".$highestColumn."1"

        )->applyFromArray([

            "font"=>[
                "bold"=>true
            ],

            "fill"=>[
                "fillType"=>Fill::FILL_SOLID,
                "startColor"=>[
                    "rgb"=>"CFE2F3"
                ]
            ],

            "alignment"=>[
                "horizontal"=>Alignment::HORIZONTAL_CENTER,
                "vertical"=>Alignment::VERTICAL_CENTER
            ],

            "borders"=>[
                "allBorders"=>[
                    "borderStyle"=>Border::BORDER_THIN
                ]
            ]

        ]);

        /*
        ----------------------------
        Data Rows
        ----------------------------
        */

        $rowIndex=2;

        foreach($rows as $row)
        {

            foreach($headers as $index=>$header)
            {

                $column=

                    Coordinate::stringFromColumnIndex(

                        $index+1

                    );

                $value=

                    $row[$header] ?? "";

                if(is_bool($value))
                {
                    $value=$value ? "TRUE" : "FALSE";
                }

                elseif(is_array($value))
                {
                    $value=json_encode(

                        $value,

                        JSON_UNESCAPED_UNICODE

                    );
                }

                $sheet->setCellValue(

                    $column.$rowIndex,

                    $value

                );

            }

            $rowIndex++;

        }

        /*
        ----------------------------
        Auto Size
        ----------------------------
        */

        foreach($headers as $index=>$header)
        {

            $sheet

                ->getColumnDimension(

                    Coordinate::stringFromColumnIndex(

                        $index+1

                    )

                )

                ->setAutoSize(true);

        }

        /*
        ----------------------------
        Freeze Header
        ----------------------------
        */

        $sheet->freezePane("A2");

        /*
        ----------------------------
        Autofilter
        ----------------------------
        */

        $sheet->setAutoFilter(

            "A1:".$highestColumn.($rowIndex-1)

        );

    }

}