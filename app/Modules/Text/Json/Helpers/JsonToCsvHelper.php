<?php

namespace App\Modules\Text\Json\Helpers;

use ZipArchive;

use App\Modules\Text\Json\Common\Tabular\ReadableCsvBuilder;
use App\Modules\Text\Json\Common\Tabular\FlattenedCsvBuilder;
use App\Modules\Text\Json\Common\Package\ManifestBuilder;

class JsonToCsvHelper
{
    public function convert(
        array $json,
        string $zipPath
    ): void {

        $tempDir =
            WRITEPATH .
            "exports/csv_" .
            uniqid();

        if (!is_dir($tempDir)) {

            mkdir(
                $tempDir,
                0777,
                true
            );
        }

        /*
        ==============================================
        READABLE
        ==============================================
        */

        $readableDir =
            $tempDir .
            "/readable";

        mkdir(
            $readableDir,
            0777,
            true
        );

        $readableBuilder =
            new ReadableCsvBuilder();

        $readableBuilder->build(
            $json,
            $readableDir
        );


        /*
        ==============================================
        FLATTENED
        ==============================================
        */

        $flattenedDir =
            $tempDir .
            "/flattened";

        mkdir(
            $flattenedDir,
            0777,
            true
        );

        $flattenedBuilder =
            new FlattenedCsvBuilder();

        $flattenedBuilder->build(
            $json,
            $flattenedDir .
            "/output_flattened.csv"
        );


        /*
        ==============================================
        ZIP
        ==============================================
        */

        $zip =
            new ZipArchive();

        $zipResult =
            $zip->open(
                $zipPath,
                ZipArchive::CREATE |
                ZipArchive::OVERWRITE
            );

        if ($zipResult !== true) {

            throw new \RuntimeException(
                "Could not create ZIP file. Error code: " .
                $zipResult
            );
        }

        /*
        Add readable CSV files
        */

        $this->addFolder(
            $zip,
            $readableDir,
            "readable"
        );

        /*
        Add flattened CSV
        */

        $this->addFolder(
            $zip,
            $flattenedDir,
            "flattened"
        );


        /*
        ==============================================
        MANIFEST
        ==============================================
        */

        $builder =
            new ManifestBuilder();

        /*
        Get generated readable entity names
        */

        $entityNames = [];

        foreach (
            scandir($readableDir)
            as $file
        ) {

            if (
                $file === "." ||
                $file === ".."
            ) {
                continue;
            }

            if (
                pathinfo(
                    $file,
                    PATHINFO_EXTENSION
                ) !== "csv"
            ) {
                continue;
            }

            $entityNames[] =
                pathinfo(
                    $file,
                    PATHINFO_FILENAME
                );
        }

        $manifest =
            $builder->build(
                "json",
                "csv",
                $entityNames,
                true,
                true
            );

        $manifestPath =
            $tempDir .
            "/manifest.json";

        file_put_contents(
            $manifestPath,
            json_encode(
                $manifest,
                JSON_PRETTY_PRINT |
                JSON_UNESCAPED_UNICODE
            )
        );

        $zip->addFile(
            $manifestPath,
            "manifest.json"
        );

        /*
        Finish ZIP
        */

        if (!$zip->close()) {

            throw new \RuntimeException(
                "Could not finalize ZIP file."
            );
        }

        /*
        Remove temporary files
        */

        $this->deleteFolder(
            $tempDir
        );
    }


    private function addFolder(
        ZipArchive $zip,
        string $folder,
        string $zipFolder
    ): void {

        foreach (
            scandir($folder)
            as $file
        ) {

            if (
                $file === "." ||
                $file === ".."
            ) {
                continue;
            }

            $fullPath =
                $folder .
                DIRECTORY_SEPARATOR .
                $file;

            /*
            Only add files.
            */

            if (!is_file($fullPath)) {
                continue;
            }

            $zip->addFile(
                $fullPath,
                $zipFolder .
                "/" .
                $file
            );
        }
    }


    private function deleteFolder(
        string $dir
    ): void {

        if (!is_dir($dir)) {
            return;
        }

        foreach (
            scandir($dir)
            as $item
        ) {

            if (
                $item === "." ||
                $item === ".."
            ) {
                continue;
            }

            $path =
                $dir .
                DIRECTORY_SEPARATOR .
                $item;

            if (is_dir($path)) {

                $this->deleteFolder(
                    $path
                );

            } else {

                unlink($path);
            }
        }

        rmdir($dir);
    }
}

