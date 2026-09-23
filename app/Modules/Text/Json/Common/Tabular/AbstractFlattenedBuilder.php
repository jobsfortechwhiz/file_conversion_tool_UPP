<?php

namespace App\Modules\Text\Json\Common\Tabular;

abstract class AbstractFlattenedBuilder
{
    abstract protected function getExtension(): string;

    abstract protected function createWriter();


    public function build(
        array $json,
        string $outputFile
    ): void {

        $flattener =
            new JsonFlattener();

        /*
        IMPORTANT:
        flatten() now returns multiple rows.
        */

        $rows =
            $flattener->flatten(
                $json
            );

        $writer =
            $this->createWriter();

        $writer->write(
            $outputFile,
            "Flattened",
            $rows
        );
    }
}

