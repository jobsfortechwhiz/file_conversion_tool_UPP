<?php

//namespace App\Modules\Text\Json\Operations\JsonToTsv\Helpers;
namespace App\Modules\Text\Json\Helpers;
use ZipArchive;

use App\Modules\Text\Json\Common\Tabular\ReadableMarkdownBuilder;
use App\Modules\Text\Json\Common\Tabular\FlattenedMarkdownBuilder;

class JsonToMarkdownHelper
{
    private function normalizeData(array $data): array
{
    /*
    Case 1
    Root itself is an array of objects
    */

    if (!$this->isAssociative($data)) {

        return $data;

    }

    /*
    Case 2
    Find first nested indexed array
    */

    $array = $this->findFirstIndexedArray($data);

    if ($array !== null) {

        return $array;

    }

    /*
    Case 3
    Find sibling associative objects
    */

    $objects = $this->findSiblingObjects($data);

    if ($objects !== null) {

        return $objects;

    }

    /*
    Case 4
    Single object
    */

    return [$data];
}

private function findFirstIndexedArray(array $data): ?array
{
    foreach ($data as $value) {

        if (!is_array($value)) {

            continue;

        }

        if (!$this->isAssociative($value)) {

            return $value;

        }

        $result = $this->findFirstIndexedArray($value);

        if ($result !== null) {

            return $result;

        }

    }

    return null;
}

private function findSiblingObjects(array $data): ?array
{
    $objects = [];

    foreach ($data as $value) {

        if (!is_array($value)) {

            $objects = [];

            break;

        }

        if (!$this->isAssociative($value)) {

            $objects = [];

            break;

        }

        $objects[] = $value;
    }

    if (count($objects) >= 2) {

        return $objects;

    }

    foreach ($data as $value) {

        if (!is_array($value)) {

            continue;

        }

        $result = $this->findSiblingObjects($value);

        if ($result !== null) {

            return $result;

        }

    }

    return null;
}

public function convert(
    array $json,
    string $zipPath
): void
{

    $tempDir =
        WRITEPATH .
        "exports/Tsv_" .
        uniqid();

    if(!is_dir($tempDir))
    {
        mkdir(
            $tempDir,
            0777,
            true
        );
    }

    /*
    --------------------------
    readable folder
    --------------------------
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
   new ReadableMarkdownBuilder();

    $readableBuilder->build(

        $json,

        $readableDir

    );

    /*
    --------------------------
    flattened folder
    --------------------------
    */

    $flattenedDir =
        $tempDir .
        "/flattened";

    mkdir(
        $flattenedDir,
        0777,
        true
    );

    $flattenBuilder =
   new FlattenedMarkdownBuilder();

    $flattenBuilder->build(

        $json,

        $flattenedDir .
        "/output_flattened.md"

    );

    /*
    --------------------------
    ZIP
    --------------------------
    */

    $zip =
        new ZipArchive();

    $zip->open(

        $zipPath,

        ZipArchive::CREATE
        |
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

    $zip->close();

    $this->deleteFolder(
        $tempDir
    );

}

private function addFolder(
    ZipArchive $zip,
    string $folder,
    string $zipFolder
): void
{

    foreach(
        scandir($folder)
        as $file
    ){

        if(
            $file=="." ||
            $file==".."
        ){
            continue;
        }

        $zip->addFile(

            $folder .
            "/" .
            $file,

            $zipFolder .
            "/" .
            $file

        );

    }

}

private function deleteFolder(
    string $dir
): void
{

    if(!is_dir($dir))
    {
        return;
    }

    foreach(
        scandir($dir)
        as $item
    ){

        if(
            $item=="." ||
            $item==".."
        ){
            continue;
        }

        $path =
            $dir .
            "/" .
            $item;

        if(
            is_dir($path)
        ){

            $this->deleteFolder(
                $path
            );

        }
        else{

            unlink($path);

        }

    }

    rmdir($dir);

}

   private function buildTsv(array $rows): string
{
    /*
    -------------------------
    Collect all headers
    -------------------------
    */

  $headers = [];

foreach ($rows as $row) {

    foreach (array_keys($row) as $key) {

        if (!in_array($key, $headers, true)) {

            $headers[] = $key;

        }

    }

}

    /*
    -------------------------
    Open memory stream
    -------------------------
    */

    $stream = fopen(

        'php://temp',

        'r+'

    );

    /*
    Header
    */

    fputTsv(

        $stream,

        $headers

    );

    /*
    Rows
    */

    foreach ($rows as $row) {

        $line = [];

        foreach ($headers as $header) {

            $value = $row[$header] ?? '';

if (is_array($value)) {

    $value = json_encode($value);

}

$line[] = $value;

        }

        fputTsv(

            $stream,

            $line

        );

    }

    rewind($stream);

$content = stream_get_contents($stream);

fclose($stream);

return $content;
}

    private function isAssociative(array $array): bool
    {
        return array_keys($array)

            !==

            range(

                0,

                count($array)-1

            );
    }
}