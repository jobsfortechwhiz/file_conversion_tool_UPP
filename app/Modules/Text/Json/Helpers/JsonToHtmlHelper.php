<?php

namespace App\Modules\Text\Json\Helpers;

use ZipArchive;

class JsonToHtmlHelper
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
            "exports/html_" .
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
        Readable HTML
        ---------------------------------
        */

        $readablePath =
            $tempDir .
            DIRECTORY_SEPARATOR .
            "readable.html";

        file_put_contents(
            $readablePath,
            $this->buildReadableHtml($rows)
        );

        /*
        ---------------------------------
        Flattened HTML
        ---------------------------------
        */

        $flattenedPath =
            $tempDir .
            DIRECTORY_SEPARATOR .
            "flattened.html";

        file_put_contents(
            $flattenedPath,
            $this->buildFlattenedHtml($rows)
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
            "readable.html"
        );

        $zip->addFile(
            $flattenedPath,
            "flattened.html"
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

        /*
        Root is already:

        [
            {...},
            {...}
        ]
        */

        if (!$this->isAssociative($data)) {

            return $data;
        }

        /*
        Find first nested indexed array
        */

        $array =
            $this->findFirstIndexedArray(
                $data
            );

        if ($array !== null) {

            return $array;
        }

        /*
        Single object
        */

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
    Readable HTML
    =================================
    */

    private function buildReadableHtml(
        array $rows
    ): string {

        if (empty($rows)) {

            return "<!DOCTYPE html>
<html>
<head>
<meta charset=\"UTF-8\">
<title>JSON Data</title>
</head>
<body>
<p>No data.</p>
</body>
</html>";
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

        $html = '<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>JSON Data</title>
<style>
body {
    font-family: Arial, sans-serif;
    padding: 20px;
}

table {
    border-collapse: collapse;
    width: 100%;
}

th,
td {
    border: 1px solid #ccc;
    padding: 8px;
    text-align: left;
    vertical-align: top;
}

th {
    background: #f2f2f2;
}
</style>
</head>
<body>
<table>
<thead>
<tr>';

        foreach ($headers as $header) {

            $html .=
                '<th>' .
                htmlspecialchars(
                    (string)$header,
                    ENT_QUOTES,
                    'UTF-8'
                ) .
                '</th>';
        }

        $html .= '</tr>
</thead>
<tbody>';

        foreach ($rows as $row) {

            if (!is_array($row)) {

                continue;
            }

            $html .= '<tr>';

            foreach ($headers as $header) {

                $value =
                    $row[$header] ?? '';

                if (is_array($value)) {

                    $value =
                        json_encode(
                            $value,
                            JSON_PRETTY_PRINT |
                            JSON_UNESCAPED_UNICODE
                        );
                }

                $html .=
                    '<td>' .
                    nl2br(
                        htmlspecialchars(
                            (string)$value,
                            ENT_QUOTES,
                            'UTF-8'
                        )
                    ) .
                    '</td>';
            }

            $html .= '</tr>';
        }

        $html .= '</tbody>
</table>
</body>
</html>';

        return $html;
    }


    /*
    =================================
    Flattened HTML
    =================================
    */

    private function buildFlattenedHtml(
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
            $this->buildReadableHtml(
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

