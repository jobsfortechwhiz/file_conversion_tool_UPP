<?php

namespace App\Modules\Text\Json\Common\Tabular;

use PhpOffice\PhpSpreadsheet\IOFactory;

class WorkbookReader
{

    /**
     * Returns
     *
     * [
     *      "Company"=>[
     *          [
     *              "Name"=>"Tech",
     *              "Founded"=>2010
     *          ]
     *      ],
     *      "Departments"=>[
     *          ...
     *      ]
     * ]
     */
    public function read(

        string $file

    ): array
    {

        $spreadsheet =

            IOFactory::load(

                $file

            );

        $result = [];

        foreach(

            $spreadsheet->getWorksheetIterator()

            as $sheet

        ){

            $rows =

                $sheet

                ->toArray(

                    null,

                    true,

                    true,

                    false

                );

            if(

                empty($rows)

            ){

                continue;

            }

            /*
            Header Row
            */

            $headers =

                array_map(

                    "trim",

                    $rows[0]

                );

            $sheetRows = [];

            /*
            Data Rows
            */

            for(

                $i=1;

                $i<count($rows);

                $i++

            ){

                $values =

                    $rows[$i];

                /*
                Ignore blank rows
                */

                if(

                    count(

                        array_filter(

                            $values,

                            static fn($v)=>$v!==null && $v!==""

                        )

                    )===0

                ){

                    continue;

                }

                $record = [];

                foreach(

                    $headers as

                    $index=>$header

                ){

                    if(

                        $header===""

                    ){

                        continue;

                    }

                    $record[$header] =

                        $values[$index] ?? "";

                }

                $sheetRows[] =

                    $record;

            }

            $result[

                $sheet->getTitle()

            ] =

                $sheetRows;

        }

        return $result;

    }

}