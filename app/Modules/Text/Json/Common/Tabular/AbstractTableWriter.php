<?php

namespace App\Modules\Text\Json\Common\Tabular;

abstract class AbstractTableWriter
{

    public function write(
        string $path,
        string $title,
        array $rows
    ): void
    {

        if (empty($rows)) {

            file_put_contents($path, "");

            return;

        }

        $stream = fopen($path, "w");

        $headers = $this->collectHeaders($rows);

        $this->beginDocument(

            $stream,

            $title,

            $headers

        );

        foreach ($rows as $row) {

            $normalized = [];

            foreach ($headers as $header) {

                $value =

                    $row[$header]

                    ??

                    "";

                if (is_array($value)) {

                    $value = json_encode(

                        $value,

                        JSON_UNESCAPED_UNICODE

                    );

                }

                if ($value === null) {

                    $value = "";

                }

                $normalized[] = $value;

            }

            $this->writeRow(

                $stream,

                $normalized

            );

        }

        $this->endDocument($stream);

        fclose($stream);

    }

  protected function collectHeaders(
    array $rows
): array
{

    $headers = [];

    foreach ($rows as $row) {

        if (!is_array($row)) {

            continue;

        }

        foreach (array_keys($row) as $key) {

            if (!in_array(
                $key,
                $headers,
                true
            )) {

                $headers[] = $key;

            }

        }

    }

    return $headers;

}

    abstract protected function beginDocument(

        $stream,

        string $title,

        array $headers

    ): void;

    abstract protected function writeRow(

        $stream,

        array $row

    ): void;

    abstract protected function endDocument(

        $stream

    ): void;

}