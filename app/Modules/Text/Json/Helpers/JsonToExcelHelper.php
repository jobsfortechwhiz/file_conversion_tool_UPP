<?php

namespace App\Modules\Text\Json\Helpers;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class JsonToExcelHelper
{
    public function convert(array $json): string
    {
        /*
        ------------------------------------
        Flatten JSON
        ------------------------------------
        */

        $flat = [];

        $this->flatten(

            $json,

            "",

            $flat

        );

        /*
        ------------------------------------
        Spreadsheet
        ------------------------------------
        */

        $spreadsheet = new Spreadsheet();

        $sheet = $spreadsheet->getActiveSheet();

        /*
        ------------------------------------
        Headers
        ------------------------------------
        */

        $column = 1;

        foreach ($flat as $key => $value) {

            $cell = Coordinate::stringFromColumnIndex($column)."1";

            $sheet->setCellValue(

                $cell,

                $key

            );

            $column++;

        }

        /*
        ------------------------------------
        Values
        ------------------------------------
        */

        $column = 1;

        foreach ($flat as $value) {

            if (is_bool($value)) {

                $value = $value ? "true" : "false";

            }

            $cell = Coordinate::stringFromColumnIndex($column)."2";

            $sheet->setCellValue(

                $cell,

                $value

            );

            $column++;

        }

        /*
        ------------------------------------
        Save
        ------------------------------------
        */

        $file = WRITEPATH .

            "exports/output.xlsx";

        if (!is_dir(dirname($file))) {

            mkdir(

                dirname($file),

                0777,

                true

            );

        }

        $writer = new Xlsx($spreadsheet);

        $writer->save($file);

        return base64_encode(

            file_get_contents($file)

        );
    }

    /*
    ====================================
    Recursive Flatten
    ====================================
    */

    private function flatten(

        mixed $value,

        string $prefix,

        array &$result

    ): void {

        /*
        Object
        */

        if (

            is_array($value)

            &&

            !$this->isList($value)

        ) {

            foreach ($value as $key => $val) {

                $this->flatten(

                    $val,

                    $prefix === ""

                        ? $key

                        : $prefix.".".$key,

                    $result

                );

            }

            return;

        }

        /*
        List
        */

        if (is_array($value)) {

            foreach ($value as $index => $val) {

                $this->flatten(

                    $val,

                    $prefix.".".$index,

                    $result

                );

            }

            return;

        }

        /*
        Primitive
        */

        $result[$prefix] = $value;
    }

    /*
    ====================================
    Detect List
    ====================================
    */

    private function isList(array $array): bool
    {
        if (function_exists("array_is_list")) {

            return array_is_list($array);

        }

        return array_keys($array)

            === range(

                0,

                count($array)-1

            );
    }
}