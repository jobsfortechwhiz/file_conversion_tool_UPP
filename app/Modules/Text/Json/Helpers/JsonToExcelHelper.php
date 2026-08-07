<?php

namespace App\Modules\Text\Json\Helpers;

use App\Modules\Text\Json\Common\Tabular\FlattenedExcelBuilder;
use App\Modules\Text\Json\Common\Tabular\ReadableExcelBuilder;
use ZipArchive;


class JsonToExcelHelper
{
    /**
     * Creates:
     *   output_flattened.xlsx
     *   output_readable.xlsx
     * and packs them into output_excel.zip
     */
    public function convert(
        array $json,
        string $zipPath
    ): string {

        $exportDir = WRITEPATH . "exports/";

        if (!is_dir($exportDir)) {
            mkdir(
                $exportDir,
                0777,
                true
            );
        }

        /*
        ----------------------------------
        Generate Flattened Workbook
        ----------------------------------
        */

        $flattenedPath =
            $exportDir . "output_flattened.xlsx";

        $flattenedBuilder =
            new FlattenedExcelBuilder();

        $flattenedBuilder->build(
            $json,
            $flattenedPath
        );

        /*
        ----------------------------------
        Generate Readable Workbook
        ----------------------------------
        */

        $readablePath =
            $exportDir . "output_readable.xlsx";

        $readableBuilder =
            new ReadableExcelBuilder();

        $readableBuilder->build(
            $json,
            $readablePath
        );

        /*
        ----------------------------------
        Remove old ZIP if exists
        ----------------------------------
        */

        if (file_exists($zipPath)) {
            unlink($zipPath);
        }

        /*
        ----------------------------------
        Create ZIP
        ----------------------------------
        */

        $zip = new ZipArchive();

        if (
            $zip->open(
                $zipPath,
                ZipArchive::CREATE | ZipArchive::OVERWRITE
            ) !== true
        ) {
            throw new \RuntimeException(
                "Unable to create ZIP archive."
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