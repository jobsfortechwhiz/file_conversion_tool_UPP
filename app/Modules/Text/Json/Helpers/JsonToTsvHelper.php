<?php

namespace App\Modules\Text\Json\Helpers;

use ZipArchive;
use App\Modules\Text\Json\Common\Tabular\FlattenedTsvBuilder;
use App\Modules\Text\Json\Common\Package\ManifestBuilder;

class JsonToTsvHelper
{
    public function convert(
        array $json,
        string $zipPath
    ): void {

        $tempDir =
            WRITEPATH .
            "exports/tsv_" .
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


        $table =
            $this->normalizeData($json);

        $entityName =
            $table["name"];

        $rows =
            $table["rows"];


        $tsvPath =
            $readableDir .
            DIRECTORY_SEPARATOR .
            $entityName .
            ".tsv";


        file_put_contents(
            $tsvPath,
            $this->buildTsv($rows)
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
            new FlattenedTsvBuilder();


        $flattenedBuilder->build(
            $json,
            $flattenedDir .
            "/output_flattened.tsv"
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
        No JsonEntityExtractor.
        One collection = one entity.
        */

        $manifest =
            $builder->build(
                "json",
                "tsv",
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


        $this->deleteFolder(
            $tempDir
        );
    }


    /*
    ==================================================
    NORMALIZE
    ==================================================
    */

    private function normalizeData(
        array $data
    ): array {

        if (
            !$this->isAssociative($data)
        ) {

            return [
                "name" => "Data",
                "rows" => $data
            ];
        }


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


        return [
            "name" => "Data",
            "rows" => [
                $data
            ]
        ];
    }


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
    BUILD TSV
    ==================================================
    */

    private function buildTsv(
        array $rows
    ): string {

        if (
            empty($rows)
        ) {

            return "";
        }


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
            $headers,
            "\t"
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
                $line,
                "\t"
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