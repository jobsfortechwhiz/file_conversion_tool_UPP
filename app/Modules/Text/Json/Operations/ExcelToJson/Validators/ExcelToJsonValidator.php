<?php

namespace App\Modules\Text\Json\Operations\ExcelToJson\Validators;

use CodeIgniter\HTTP\Files\UploadedFile;

class ExcelToJsonValidator
{

    public function validate(

        UploadedFile $file

    ): array
    {

        $errors=[];

        if(!$file->isValid()){

            $errors[]="Please upload a valid Excel file.";

            return $errors;

        }

        $ext=strtolower(

            $file->getExtension()

        );

        if(

            !in_array(

                $ext,

                [

                    "xlsx",

                    "xls",

                    "csv"

                ]

            )

        ){

            $errors[]="Supported files: xlsx, xls, csv.";

        }

        return $errors;

    }

}