<?php

namespace App\Modules\Text\Json\Helpers;

use App\Modules\Text\Json\Common\Tabular\FlattenedExcelBuilder;
use App\Modules\Text\Json\Common\Tabular\ReadableExcelBuilder;
use ZipArchive;

class JsonToExcelHelper
{

    public function convert(

        array $json,

        string $zipPath

    ): string {

        $tempDir = WRITEPATH . "exports/";

        if (!is_dir($tempDir)) {

            mkdir(

                $tempDir,

                0777,

                true

            );

        }

        /*
        -----------------------------
        Flattened Workbook
        -----------------------------
        */

        $flattenedPath =

            $tempDir .

            "output_flattened.xlsx";

        $flattenedBuilder =

            new FlattenedExcelBuilder();

        $flattenedBuilder->build(

            $json,

            $flattenedPath

        );

        /*
        -----------------------------
        Readable Workbook
        -----------------------------
        */

        $readablePath =

            $tempDir .

            "output_readable.xlsx";

        $readableBuilder =

            new ReadableExcelBuilder();

        $readableBuilder->build(

            $json,

            $readablePath

        );

        /*
        -----------------------------
        ZIP
        -----------------------------
        */

        $zip = new ZipArchive();

        if (

            $zip->open(

                $zipPath,

                ZipArchive::CREATE |

                ZipArchive::OVERWRITE

            ) !== true

        ) {

            throw new \RuntimeException(

                "Unable to create ZIP."

            );

        }

        $zip->addFile(

            $flattenedPath,

            "output_flattened.xlsx"

        );

        $zip->addFile(

            $readablePath,

            "output_readable.xlsx"

        );

        $zip->close();

        return $zipPath;

    }

}