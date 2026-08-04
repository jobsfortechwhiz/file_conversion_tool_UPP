<?php

namespace App\Modules\Text\Json\Operations\ExcelToJson\DTO;

use CodeIgniter\HTTP\Files\UploadedFile;

class ExcelToJsonRequest
{
    public function __construct(

        public readonly UploadedFile $file

    ){}
}