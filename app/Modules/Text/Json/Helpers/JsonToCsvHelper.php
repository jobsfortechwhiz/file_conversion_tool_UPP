<?php

//namespace App\Modules\Text\Json\Operations\JsonToCsv\Helpers;
namespace App\Modules\Text\Json\Helpers;

class JsonToCsvHelper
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
    public function convert(array $data): string
    {
        /*
        Convert single object
        into array of objects
        */

$data = $this->normalizeData($data);

        /*
        Nothing to convert
        */

        if (empty($data)) {

            return '';

        }

        foreach ($data as $row) {

    if (!is_array($row)) {

        throw new \RuntimeException(
            'CSV conversion requires an array of JSON objects.'
        );

    }

}
        $rows = [];

        foreach ($data as $row) {

            $rows[] =

                JsonFlattenHelper::flattenStatic(

                    $row

                );

        }

        return $this->buildCsv($rows);
    }

   private function buildCsv(array $rows): string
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

    fputcsv(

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

        fputcsv(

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