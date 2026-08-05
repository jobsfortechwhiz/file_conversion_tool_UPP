<?php

namespace App\Modules\Text\Json\Common\Tabular;

use App\Modules\Text\Json\Common\JsonUnflattener;

class FlattenedWorkbookParser
{

    public function parse(array $workbook): array
    {

        if(empty($workbook))
        {
            return [];
        }

        /*
        Flattened workbook always has
        one worksheet.
        */

        $sheetRows = reset($workbook);

        if(empty($sheetRows))
        {
            return [];
        }

        /*
        One exported JSON corresponds
        to one row.
        */

        $row = $sheetRows[0];

        $flat = [];

        foreach($row as $key=>$value)
        {

            $key = trim($key);

            if($key==="")
            {
                continue;
            }

            /*
            Ignore empty cells
            */

            if($value==="" || $value===null)
            {
                continue;
            }

            /*
            Restore primitive types
            */

            if($value==="TRUE")
            {
                $value=true;
            }
            elseif($value==="FALSE")
            {
                $value=false;
            }
            elseif(is_numeric($value))
            {

                if((string)(int)$value==(string)$value)
                {
                    $value=(int)$value;
                }
                else
                {
                    $value=(float)$value;
                }

            }

            $flat[$key]=$value;

        }

        $unflattener =

            new JsonUnflattener();

        return

            $unflattener->unflatten(

                $flat

            );

    }

}