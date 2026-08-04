<?php

namespace App\Modules\Text\Json\Helpers;

use PhpOffice\PhpSpreadsheet\IOFactory;

class ExcelToJsonHelper
{

    public function convert(string $filePath): string
    {

        $spreadsheet=

            IOFactory::load(

                $filePath

            );

        $sheet=

            $spreadsheet->getActiveSheet();

        $rows=

            $sheet->toArray();

        if(empty($rows)){

            return "[]";

        }

        $headers=array_shift(

            $rows

        );

        $result=[];

        foreach($rows as $row){

            if(

                count(

                    array_filter(

                        $row,

                        fn($v)=>$v!==null && $v!==''

                    )

                )===0

            ){

                continue;

            }

            $item=[];

            foreach($headers as $index=>$header){

                $item[$header]=$row[$index] ?? null;

            }

            $result[]=$item;

        }

        return json_encode(

            $result,

            JSON_PRETTY_PRINT|

            JSON_UNESCAPED_UNICODE|

            JSON_UNESCAPED_SLASHES

        );

    }

}