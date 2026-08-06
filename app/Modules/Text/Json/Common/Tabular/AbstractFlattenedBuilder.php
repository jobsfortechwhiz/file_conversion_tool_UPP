<?php

namespace App\Modules\Text\Json\Common\Tabular;

abstract class AbstractFlattenedBuilder
{

    abstract protected function getExtension(): string;

    abstract protected function createWriter();

    public function build(

        array $json,

        string $outputFile

    ): void
    {
$flattener = new JsonFlattener();

$rows = [

    $flattener->flatten($json)

];

$writer =

    $this->createWriter();

$writer->write(

    $outputFile,

    "Flattened",

    $rows

);

    }

}