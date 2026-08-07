<?php

namespace App\Modules\Text\Json\Helpers;

use ZipArchive;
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
        --------------------------------
        READABLE
        --------------------------------
        */

        $readableDir =
            $tempDir .
            "/readable";

        mkdir(
            $readableDir,
            0777,
            true
        );

        /*
        Find the actual collection of
        rows.
        */

        $table =
            $this->normalizeData($json);

        $entityName =
            $table["name"];

        $rows =
            $table["rows"];

        /*
        Create ONE CSV file.
        */

        $csvPath =
            $readableDir .
            DIRECTORY_SEPARATOR .
            $entityName .
            ".csv";

        file_put_contents(
            $csvPath,
            $this->buildCsv($rows)
        );

        /*
        --------------------------------
        FLATTENED
        --------------------------------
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
        --------------------------------
        ZIP
        --------------------------------
        */

        $zip =
            new ZipArchive();

        $zip->open(
            $zipPath,
            ZipArchive::CREATE |
            ZipArchive::OVERWRITE
        );

        $this->addFolder(
            $zip,
            $readableDir,
            "readable"
        );

        $this->addFolder(
            $zip,
            $flattenedDir,
            "flattened"
        );

        /*
        --------------------------------
        MANIFEST
        --------------------------------
        */

        $builder =
            new ManifestBuilder();

        /*
        IMPORTANT:
        Do NOT use JsonEntityExtractor.

        We have exactly one readable
        entity for this conversion.
        */

        $manifest =
            $builder->build(
                "json",
                "csv",
                [
                    $entityName
                ],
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

        $zip->close();

        /*
        Temporary folder can now
        be removed.
        */

        $this->deleteFolder(
            $tempDir
        );
    }


    /*
    ==================================================
    NORMALIZE JSON INTO ONE TABLE
    ==================================================
    */

    private function normalizeData(
        array $data
    ): array {

        /*
        --------------------------------
        Case 1:
        Root itself is an array of rows
        --------------------------------
        */

        if (
            !$this->isAssociative($data)
        ) {

            return [
                "name" => "Data",
                "rows" => $data
            ];
        }


        /*
        --------------------------------
        Case 2:
        Find first nested indexed array
        --------------------------------
        */

        foreach (
            $data as $key => $value
        ) {

            if (
                !is_array($value)
            ) {

                continue;
            }


            if (
                !$this->isAssociative($value)
            ) {

                return [
                    "name" =>
                        $this->safeName(
                            (string)$key
                        ),

                    "rows" =>
                        $value
                ];
            }


            $nested =
                $this->findNestedRows(
                    $value,
                    (string)$key
                );

            if (
                $nested !== null
            ) {

                return $nested;
            }
        }


        /*
        --------------------------------
        Case 3:
        Single JSON object
        --------------------------------
        */

        return [
            "name" => "Data",
            "rows" => [
                $data
            ]
        ];
    }


    /*
    ==================================================
    FIND NESTED ROW COLLECTION
    ==================================================
    */

    private function findNestedRows(
        array $data,
        string $name
    ): ?array {

        foreach (
            $data as $key => $value
        ) {

            if (
                !is_array($value)
            ) {

                continue;
            }


            /*
            Indexed array = collection
            */

            if (
                !$this->isAssociative($value)
            ) {

                return [
                    "name" =>
                        $this->safeName(
                            (string)$key
                        ),

                    "rows" =>
                        $value
                ];
            }


            $result =
                $this->findNestedRows(
                    $value,
                    (string)$key
                );

            if (
                $result !== null
            ) {

                return $result;
            }
        }

        return null;
    }


    /*
    ==================================================
    BUILD CSV
    ==================================================
    */

    private function buildCsv(
        array $rows
    ): string {

        if (
            empty($rows)
        ) {

            return "";
        }

        /*
        Collect all headers.
        */

        $headers = [];

        foreach (
            $rows as $row
        ) {

            if (
                !is_array($row)
            ) {

                continue;
            }

            foreach (
                array_keys($row)
                as $key
            ) {

                if (
                    !in_array(
                        $key,
                        $headers,
                        true
                    )
                ) {

                    $headers[] = $key;
                }
            }
        }


        if (
            empty($headers)
        ) {

            return "";
        }


        $stream =
            fopen(
                "php://temp",
                "r+"
            );


        /*
        Header
        */

        fputcsv(
            $stream,
            $headers
        );


        /*
        Rows
        */

        foreach (
            $rows as $row
        ) {

            if (
                !is_array($row)
            ) {

                continue;
            }

            $line = [];

            foreach (
                $headers as $header
            ) {

                $value =
                    $row[$header]
                    ??
                    "";


                /*
                Arrays/objects inside a
                CSV cell become JSON text.
                */

                if (
                    is_array($value)
                ) {

                    $value =
                        json_encode(
                            $value,
                            JSON_UNESCAPED_UNICODE
                        );
                }

                elseif (
                    is_bool($value)
                ) {

                    $value =
                        $value
                        ? "true"
                        : "false";
                }

                elseif (
                    $value === null
                ) {

                    $value = "";
                }

                $line[] = $value;
            }

            fputcsv(
                $stream,
                $line
            );
        }


        rewind($stream);

        $content =
            stream_get_contents(
                $stream
            );

        fclose($stream);

        return $content;
    }


    /*
    ==================================================
    SAFE FILE NAME
    ==================================================
    */

    private function safeName(
        string $name
    ): string {

        $name =
            preg_replace(
                '/[^A-Za-z0-9_-]/',
                '_',
                $name
            );

        return
            $name !== ""
            ? $name
            : "Data";
    }


    /*
    ==================================================
    ASSOCIATIVE CHECK
    ==================================================
    */

    private function isAssociative(
        array $array
    ): bool {

        return
            array_keys($array)
            !==
            range(
                0,
                count($array) - 1
            );
    }


    /*
    ==================================================
    ADD FOLDER TO ZIP
    ==================================================
    */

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
                $file === "."
                ||
                $file === ".."
            ) {

                continue;
            }

            $zip->addFile(
                $folder .
                DIRECTORY_SEPARATOR .
                $file,

                $zipFolder .
                "/" .
                $file
            );
        }
    }


    /*
    ==================================================
    DELETE TEMPORARY FOLDER
    ==================================================
    */

    private function deleteFolder(
        string $dir
    ): void {

        if (
            !is_dir($dir)
        ) {

            return;
        }

        foreach (
            scandir($dir)
            as $item
        ) {

            if (
                $item === "."
                ||
                $item === ".."
            ) {

                continue;
            }

            $path =
                $dir .
                DIRECTORY_SEPARATOR .
                $item;

            if (
                is_dir($path)
            ) {

                $this->deleteFolder(
                    $path
                );
            }

            else {

                unlink($path);
            }
        }

        rmdir($dir);
    }
}