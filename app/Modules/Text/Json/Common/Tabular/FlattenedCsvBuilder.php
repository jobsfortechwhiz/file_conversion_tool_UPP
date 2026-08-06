<?php

namespace App\Modules\Text\Json\Common\Tabular;

class FlattenedCsvBuilder extends AbstractFlattenedBuilder
{

    protected function getExtension(): string
    {

        return "csv";

    }

    protected function createWriter()
    {

        return new CsvWriter();

    }

}