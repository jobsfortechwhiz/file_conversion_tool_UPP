<?php

namespace App\Modules\Text\Json\Helpers;

use ZipArchive;

class JsonToMarkdownHelper
{
    public function convert(
        array $json,
        string $zipPath
    ): void {

        /*
        ---------------------------------
        Normalize JSON into rows
        ---------------------------------
        */

        $rows = $this->normalizeData($json);

        /*
        ---------------------------------
        Temporary directory
        ---------------------------------
        */

        $tempDir =
            WRITEPATH .
            "exports/markdown_" .
            uniqid();

        if (!is_dir($tempDir)) {

            mkdir(
                $tempDir,
                0777,
                true
            );
        }

        /*
        ---------------------------------
        Readable Markdown
        ---------------------------------
        */

        $readablePath =
            $tempDir .
            DIRECTORY_SEPARATOR .
            "readable.md";

        file_put_contents(
            $readablePath,
            $this->buildReadableMarkdown($rows)
        );

        /*
        ---------------------------------
        Flattened Markdown
        ---------------------------------
        */

        $flattenedPath =
            $tempDir .
            DIRECTORY_SEPARATOR .
            "flattened.md";

        file_put_contents(
            $flattenedPath,
            $this->buildFlattenedMarkdown($rows)
        );

        /*
        ---------------------------------
        Create ZIP
        ---------------------------------
        */

        $zip = new ZipArchive();

        if (
            $zip->open(
                $zipPath,
                ZipArchive::CREATE |
                ZipArchive::OVERWRITE
            ) !== true
        ) {

            $this->deleteFolder($tempDir);

            throw new \RuntimeException(
                "Unable to create ZIP file."
            );
        }

        $zip->addFile(
            $readablePath,
            "readable.md"
        );

        $zip->addFile(
            $flattenedPath,
            "flattened.md"
        );

        $zip->close();

        /*
        ---------------------------------
        Remove temporary files
        ---------------------------------
        */

        $this->deleteFolder($tempDir);
    }


    /*
    =================================
    Normalize JSON
    =================================
    */

    private function normalizeData(
        array $data
    ): array {

        if (!$this->isAssociative($data)) {

            return $data;
        }

        $array =
            $this->findFirstIndexedArray(
                $data
            );

        if ($array !== null) {

            return $array;
        }

        return [$data];
    }


    private function findFirstIndexedArray(
        array $data
    ): ?array {

        foreach ($data as $value) {

            if (!is_array($value)) {

                continue;
            }

            if (!$this->isAssociative($value)) {

                return $value;
            }

            $result =
                $this->findFirstIndexedArray(
                    $value
                );

            if ($result !== null) {

                return $result;
            }
        }

        return null;
    }


    /*
    =================================
    Readable Markdown
    =================================
    */

    private function buildReadableMarkdown(
        array $rows
    ): string {

        if (empty($rows)) {

            return "# JSON Data\n\nNo data.\n";
        }

        $headers = [];

        foreach ($rows as $row) {

            if (!is_array($row)) {

                continue;
            }

            foreach (array_keys($row) as $key) {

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

        $markdown = "# JSON Data\n\n";

        /*
        Header
        */

        $markdown .= "|";

        foreach ($headers as $header) {

            $markdown .=
                " " .
                $this->escapeMarkdown(
                    (string)$header
                ) .
                " |";
        }

        $markdown .= "\n|";

        /*
        Separator
        */

        foreach ($headers as $header) {

            $markdown .= " --- |";
        }

        $markdown .= "\n";

        /*
        Rows
        */

        foreach ($rows as $row) {

            if (!is_array($row)) {

                continue;
            }

            $markdown .= "|";

            foreach ($headers as $header) {

                $value =
                    $row[$header] ?? '';

                if (is_array($value)) {

                    $value =
                        json_encode(
                            $value,
                            JSON_UNESCAPED_UNICODE
                        );
                }

                $value =
                    str_replace(
                        ["\r\n", "\r", "\n"],
                        "<br>",
                        (string)$value
                    );

                $markdown .=
                    " " .
                    $this->escapeMarkdown(
                        $value
                    ) .
                    " |";
            }

            $markdown .= "\n";
        }

        return $markdown;
    }


    /*
    =================================
    Flattened Markdown
    =================================
    */

    private function buildFlattenedMarkdown(
        array $rows
    ): string {

        $flatRows = [];

        foreach ($rows as $row) {

            if (!is_array($row)) {

                continue;
            }

            $flatRows[] =
                $this->flattenRow($row);
        }

        return
            $this->buildReadableMarkdown(
                $flatRows
            );
    }


    private function flattenRow(
        array $row,
        string $prefix = ''
    ): array {

        $result = [];

        foreach ($row as $key => $value) {

            $name =
                $prefix === ''
                ? (string)$key
                : $prefix . "." . $key;

            if (is_array($value)) {

                if ($this->isAssociative($value)) {

                    $nested =
                        $this->flattenRow(
                            $value,
                            $name
                        );

                    foreach (
                        $nested
                        as $nestedKey => $nestedValue
                    ) {

                        $result[$nestedKey] =
                            $nestedValue;
                    }

                } else {

                    $result[$name] =
                        json_encode(
                            $value,
                            JSON_UNESCAPED_UNICODE
                        );
                }

            } else {

                $result[$name] = $value;
            }
        }

        return $result;
    }


    /*
    =================================
    Helpers
    =================================
    */

    private function escapeMarkdown(
        string $value
    ): string {

        return str_replace(
            [
                "|",
                "\r",
                "\n"
            ],
            [
                "\\|",
                "",
                "<br>"
            ],
            $value
        );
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

                $this->deleteFolder($path);

            } else {

                unlink($path);
            }
        }

        rmdir($dir);
    }
}

