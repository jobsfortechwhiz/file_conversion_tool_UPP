<?php

namespace App\Modules\Text\Json\Common\Tabular;

abstract class AbstractReadableBuilder
{

    abstract protected function getExtension(): string;

    abstract protected function createWriter();

    public function build(

        array $json,

        string $outputFolder

    ): void
    {

        if (!is_dir($outputFolder)) {

            mkdir(

                $outputFolder,

                0777,

                true

            );

        }

        $extractor =

            new JsonEntityExtractor();

        $entities =

            $extractor->extract($json);

        $writer =

            $this->createWriter();

        foreach (

            $entities as

            $entityName => $rows

        ) {

            if (empty($rows)) {

                continue;

            }

            $writer->write(

                $outputFolder .

                DIRECTORY_SEPARATOR .

                $entityName .

                "." .

                $this->getExtension(),

                $entityName,

                $rows

            );

        }

    }

}