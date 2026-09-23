<?php

namespace App\Modules\Text\Json\Helpers;

use App\Modules\Text\Json\Common\Tabular\FlattenedExcelBuilder;
use App\Modules\Text\Json\Common\Tabular\ReadableExcelBuilder;
use ZipArchive;

class JsonToExcelHelper
{
    /**
     * Creates:
     *
     * output_flattened.xlsx
     * output_readable.xlsx
     *
     * and packs them into:
     *
     * output_excel.zip
     */
    public function convert(
        array $json,
        string $zipPath
    ): string {

        $exportDir =
            WRITEPATH .
            "exports" .
            DIRECTORY_SEPARATOR;


        /*
        ============================================
        CREATE EXPORT DIRECTORY
        ============================================
        */

        if (!is_dir($exportDir)) {

            mkdir(
                $exportDir,
                0777,
                true
            );
        }


        /*
        ============================================
        FLATTENED WORKBOOK
        ============================================
        */

        $flattenedPath =
            $exportDir .
            "output_flattened.xlsx";

        $flattenedBuilder =
            new FlattenedExcelBuilder();

        $flattenedBuilder->build(
            $json,
            $flattenedPath
        );


        /*
        ============================================
        READABLE WORKBOOK
        ============================================
        */

        $readablePath =
            $exportDir .
            "output_readable.xlsx";

        $readableBuilder =
            new ReadableExcelBuilder();

        $readableBuilder->build(
            $json,
            $readablePath
        );


        /*
        ============================================
        VERIFY FILES
        ============================================
        */

        if (!is_file($flattenedPath)) {

            throw new \RuntimeException(
                "Flattened Excel file was not created."
            );
        }

        if (!is_file($readablePath)) {

            throw new \RuntimeException(
                "Readable Excel file was not created."
            );
        }


        /*
        ============================================
        REMOVE OLD ZIP
        ============================================
        */

        if (file_exists($zipPath)) {

            unlink($zipPath);
        }


        /*
        ============================================
        CREATE ZIP
        ============================================
        */

        $zip =
            new ZipArchive();

        $result =
            $zip->open(
                $zipPath,
                ZipArchive::CREATE |
                ZipArchive::OVERWRITE
            );

        if ($result !== true) {

            throw new \RuntimeException(
                "Unable to create ZIP archive. " .
                "Error code: " .
                $result
            );
        }


        /*
        ============================================
        ADD FLATTENED WORKBOOK
        ============================================
        */

        if (
            !$zip->addFile(
                $flattenedPath,
                "output_flattened.xlsx"
            )
        ) {

            $zip->close();

            throw new \RuntimeException(
                "Unable to add flattened Excel to ZIP."
            );
        }


        /*
        ============================================
        ADD READABLE WORKBOOK
        ============================================
        */

        if (
            !$zip->addFile(
                $readablePath,
                "output_readable.xlsx"
            )
        ) {

            $zip->close();

            throw new \RuntimeException(
                "Unable to add readable Excel to ZIP."
            );
        }


        /*
        ============================================
        FINALIZE ZIP
        ============================================
        */

        if (!$zip->close()) {

            throw new \RuntimeException(
                "Unable to finalize Excel ZIP archive."
            );
        }


        /*
        ============================================
        VERIFY ZIP
        ============================================
        */

        if (!is_file($zipPath)) {

            throw new \RuntimeException(
                "Excel ZIP file was not created."
            );
        }


        return $zipPath;
    }
}

