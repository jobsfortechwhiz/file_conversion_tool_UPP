<?php

namespace App\Modules\Text\Json\Common\Package;

use ZipArchive;
use RuntimeException;

class ReversePackageImporter
{

    public function import(
        string $zipPath
    ): array
    {

        $reader =

            new ManifestReader();

        $manifest =

            $reader->read($zipPath);

        if ($manifest === null) {

            throw new RuntimeException(

                "manifest.json not found."

            );

        }

        $tempDir =

            WRITEPATH .

            "imports/package_" .

            uniqid();

        mkdir(

            $tempDir,

            0777,

            true

        );

        $zip = new ZipArchive();

        $zip->open($zipPath);

        $zip->extractTo($tempDir);

        $zip->close();

        $dispatcher =

            new ReverseDispatcher();

        $parserClass =

            $dispatcher->parserClass(

                $manifest["targetFormat"]

            );

        $parser =

            new $parserClass();

        $entities = [];

        foreach (

            $manifest["files"]

            as

            $file

        ) {

            if (

                !str_starts_with(

                    $file["path"],

                    "readable/"

                )

            ) {

                continue;

            }

            $fullPath =

                $tempDir .

                DIRECTORY_SEPARATOR .

                str_replace(

                    "/",

                    DIRECTORY_SEPARATOR,

                    $file["path"]

                );

            $entities[

                $file["entity"]

            ] =

                $parser->parse(

                    $fullPath

                );

        }

        $rebuilder =

            new \App\Modules\Text\Json\Common\JsonRebuilder();

        $json =

            $rebuilder->rebuild(

                $entities

            );

        $this->deleteFolder(

            $tempDir

        );

        return $json;

    }

    private function deleteFolder(
        string $dir
    ): void
    {

        if (!is_dir($dir)) {

            return;

        }

        foreach (

            scandir($dir)

            as

            $item

        ) {

            if (

                $item == "." ||

                $item == ".."

            ) {

                continue;

            }

            $path =

                $dir .

                "/" .

                $item;

            if (is_dir($path)) {

                $this->deleteFolder($path);

            }

            else {

                unlink($path);

            }

        }

        rmdir($dir);

    }

}